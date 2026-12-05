function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function showToast(message) {
    let toast = document.querySelector('.toast');
    if (! toast) {
        toast = document.createElement('div');
        toast.className = 'toast';
        document.body.appendChild(toast);
    }

    toast.textContent = message;
    toast.classList.add('is-visible');
    clearTimeout(showToast.timer);
    showToast.timer = setTimeout(() => toast.classList.remove('is-visible'), 2400);
}

async function request(url, { method = 'POST', body = null } = {}) {
    const response = await fetch(url, {
        method,
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: body ? JSON.stringify(body) : undefined,
    });

    const data = await response.json().catch(() => ({}));

    if (! response.ok) {
        const first = data.errors ? Object.values(data.errors).flat()[0] : null;
        throw new Error(first || data.message || 'Something went wrong. Please try again.');
    }

    return data;
}

function withButtonLoading(button, action) {
    if (! button || button.classList.contains('btn-loading') || button.dataset.locked === '1') {
        return Promise.resolve();
    }

    const wasDisabled = button.disabled;
    button.classList.add('btn-loading');
    button.disabled = true;

    return Promise.resolve()
        .then(action)
        .catch((error) => {
            showToast(error.message || 'Something went wrong.');
        })
        .finally(() => {
            button.classList.remove('btn-loading');
            button.disabled = wasDisabled || button.dataset.locked === '1';
        });
}

function updateHeaderCounts(cartCount, favCount) {
    if (typeof cartCount === 'number') {
        document.querySelectorAll('[data-cart-count]').forEach((el) => {
            el.textContent = String(cartCount);
            el.classList.toggle('hidden', cartCount === 0);
            el.classList.toggle('flex', cartCount > 0);
        });
    }

    if (typeof favCount === 'number') {
        document.querySelectorAll('[data-fav-count]').forEach((el) => {
            el.textContent = String(favCount);
            el.classList.toggle('hidden', favCount === 0);
            el.classList.toggle('flex', favCount > 0);
        });
    }
}

function paintFavorite(button, active) {
    const icon = button.querySelector('[data-heart-icon]');
    button.classList.toggle('text-rose-600', active);
    button.classList.toggle('text-stone-700', ! active);

    if (button.id === 'wishlist-btn') {
        button.textContent = active ? 'Remove from Wishlist' : 'Add to Wishlist';
        button.classList.toggle('bg-rose-600', active);
        button.classList.toggle('border-rose-600', active);
        button.classList.toggle('text-white', active);
        button.classList.toggle('bg-white', ! active);
        button.classList.toggle('border-stone-300', ! active);
        button.classList.toggle('text-[#141413]', ! active);
    }

    if (icon) {
        icon.setAttribute('fill', active ? 'currentColor' : 'none');
    }
}

function applyCartPayload(data) {
    updateHeaderCounts(data.cart_count, undefined);

    const empty = document.getElementById('cart-empty');
    const filled = document.getElementById('cart-filled');
    const items = document.getElementById('cart-items');
    const summary = document.getElementById('cart-summary');

    if (items && typeof data.items_html === 'string') {
        items.innerHTML = data.items_html;
    }
    if (summary && typeof data.summary_html === 'string') {
        summary.innerHTML = data.summary_html;
    }
    if (empty && filled && typeof data.empty === 'boolean') {
        empty.classList.toggle('hidden', ! data.empty);
        empty.classList.toggle('flex', data.empty);
        filled.classList.toggle('hidden', data.empty);
        filled.classList.toggle('grid', ! data.empty);
    }
}

function setCartLoading(on) {
    document.getElementById('cart-items')?.classList.toggle('hidden', on);
    document.getElementById('cart-skeleton')?.classList.toggle('hidden', ! on);
    document.getElementById('cart-summary')?.classList.toggle('opacity-40', on);
}

function initMobileMenu() {
    const button = document.getElementById('mobile-menu-btn');
    const drawer = document.getElementById('mobile-drawer');
    const closeBtn = document.getElementById('mobile-menu-close');
    const backdrop = document.getElementById('mobile-drawer-backdrop');
    if (! button || ! drawer) {
        return;
    }

    const open = () => {
        drawer.classList.remove('hidden');
        document.body.classList.add('drawer-open');
        button.setAttribute('aria-expanded', 'true');
    };
    const close = () => {
        drawer.classList.add('hidden');
        document.body.classList.remove('drawer-open');
        button.setAttribute('aria-expanded', 'false');
    };

    button.addEventListener('click', open);
    closeBtn?.addEventListener('click', close);
    backdrop?.addEventListener('click', close);
}

function initInfiniteScroll() {
    document.querySelectorAll('[data-infinite-scroll]').forEach((sentinel) => {
        let next = sentinel.dataset.next || '';
        let loading = false;
        const observer = new IntersectionObserver((entries) => {
            if (entries.some((entry) => entry.isIntersecting)) {
                loadMore();
            }
        }, { rootMargin: '700px' });

        const loadMore = async () => {
            if (loading || next === '') {
                return;
            }

            loading = true;
            sentinel.dataset.state = 'loading';

            try {
                const nextUrl = new URL(next, window.location.origin);
                const response = await fetch(`${nextUrl.pathname}${nextUrl.search}`, {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (! response.ok) {
                    throw new Error('Could not load more products.');
                }

                const data = await response.json();
                sentinel.insertAdjacentHTML('beforebegin', data.html || '');
                initCardGalleries();
                next = data.next || '';

                if (next === '') {
                    observer.disconnect();
                    sentinel.remove();
                }
            } catch (error) {
                showToast(error.message || 'Could not load more products.');
            } finally {
                loading = false;
                delete sentinel.dataset.state;

                if (next !== '' && sentinel.isConnected && sentinel.getBoundingClientRect().top < window.innerHeight + 700) {
                    loadMore();
                }
            }
        };

        observer.observe(sentinel);
    });
}

function initCardGalleries() {
    document.querySelectorAll('[data-card-gallery]:not([data-gallery-ready])').forEach((gallery) => {
        gallery.dataset.galleryReady = '1';
        const scroller = gallery.querySelector('[data-card-scroller]');
        if (! scroller) {
            return;
        }

        let timer = null;
        let index = 0;
        const slides = scroller.querySelectorAll('img');

        gallery.addEventListener('mouseenter', () => {
            if (slides.length < 2) {
                return;
            }
            clearInterval(timer);
            timer = setInterval(() => {
                index = (index + 1) % slides.length;
                scroller.scrollTo({ left: scroller.clientWidth * index, behavior: 'smooth' });
            }, 3000);
        });

        gallery.addEventListener('mouseleave', () => {
            clearInterval(timer);
            index = 0;
            scroller.scrollTo({ left: 0, behavior: 'smooth' });
        });
    });
}

function money(value) {
    return `₨${Number(value).toLocaleString()}`;
}

function initProductDetail() {
    const page = document.querySelector('[data-product-detail]');
    if (! page) {
        return;
    }

    let variants = [];
    try {
        variants = JSON.parse(page.dataset.variants || '[]');
    } catch {
        variants = [];
    }

    const images = [...document.querySelectorAll('[data-thumb]')].map((thumb) => thumb.dataset.src);
    const mainImage = document.getElementById('main-product-image');
    const thumbs = document.querySelectorAll('[data-thumb]');
    let selectedImage = 0;
    const preferred = variants.find((variant) => variant.stock > 0) || variants[0];
    let selectedSize = preferred?.size || null;
    let selectedColor = preferred?.color || null;
    let quantity = 1;
    const qtyValue = document.getElementById('qty-value');
    const buyTotal = document.querySelector('[data-buy-total]');
    const addButton = page.querySelector('[data-add-to-cart]');

    function currentVariant() {
        return variants.find((variant) => variant.size === selectedSize && variant.color === selectedColor) || preferred || null;
    }

    const galleryStage = document.getElementById('product-gallery-stage');
    const galleryTrack = document.getElementById('product-gallery-track');
    const gallerySlides = [...document.querySelectorAll('[data-gallery-slide]')];
    const lightbox = document.getElementById('image-lightbox');
    const lightboxImage = document.getElementById('lightbox-image');
    const lightboxCounter = document.getElementById('lightbox-counter');
    const lightboxStage = document.getElementById('lightbox-stage');

    function renderImage() {
        if (images.length === 0) {
            return;
        }
        if (galleryTrack) {
            galleryTrack.style.transitionDuration = '';
            galleryTrack.style.transform = `translateX(-${selectedImage * 100}%)`;
        } else if (mainImage) {
            mainImage.src = images[selectedImage];
        }
        if (lightboxImage) {
            lightboxImage.classList.add('opacity-0', 'scale-95');
            requestAnimationFrame(() => {
                lightboxImage.src = gallerySlides[selectedImage]?.src || images[selectedImage];
                lightboxImage.classList.remove('opacity-0', 'scale-95');
            });
        }
        if (lightboxCounter) {
            lightboxCounter.textContent = `${selectedImage + 1} / ${images.length}`;
        }
        thumbs.forEach((thumb, index) => {
            const active = index === selectedImage;
            thumb.classList.toggle('border-[#141413]', active);
            thumb.classList.toggle('ring-2', active);
            thumb.classList.toggle('ring-[#B08D57]/30', active);
            thumb.classList.toggle('border-stone-200', ! active);
        });
    }

    function prevImage() {
        if (images.length <= 1) return;
        selectedImage = selectedImage === 0 ? images.length - 1 : selectedImage - 1;
        renderImage();
    }

    function nextImage() {
        if (images.length <= 1) return;
        selectedImage = selectedImage === images.length - 1 ? 0 : selectedImage + 1;
        renderImage();
    }

    function openLightbox() {
        if (! lightbox || ! lightboxImage) return;
        lightboxImage.src = mainImage?.src || images[selectedImage] || '';
        if (lightboxCounter && images.length > 0) {
            lightboxCounter.textContent = `${selectedImage + 1} / ${images.length}`;
        }
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeLightbox() {
        if (! lightbox) return;
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function attachSwipe(element, onPrev, onNext, onTap, track = null) {
        if (! element) return;
        let startX = 0;
        let startY = 0;
        let active = false;

        element.addEventListener('pointerdown', (e) => {
            if (e.pointerType === 'mouse' && e.button !== 0) return;
            if (e.target.closest('button')) return;
            startX = e.clientX;
            startY = e.clientY;
            active = true;
            if (track && images.length > 1) {
                track.style.transitionDuration = '0ms';
            }
        });

        element.addEventListener('pointermove', (e) => {
            if (! active || ! track || images.length <= 1) return;
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;
            if (Math.abs(dx) > Math.abs(dy)) {
                track.style.transform = `translateX(calc(-${selectedImage * 100}% + ${dx}px))`;
            }
        });

        function endDrag(e) {
            if (! active) return;
            active = false;
            if (track) {
                track.style.transitionDuration = '';
            }
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;
            if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
                if (dx < 0) onNext();
                else onPrev();
            } else {
                if (track) {
                    track.style.transform = `translateX(-${selectedImage * 100}%)`;
                }
                if (Math.abs(dx) < 8 && Math.abs(dy) < 8) {
                    onTap?.();
                }
            }
        }

        element.addEventListener('pointerup', endDrag);
        element.addEventListener('pointercancel', endDrag);
    }

    function renderSelection() {
        const variant = currentVariant();
        const stock = variant?.stock || 0;
        quantity = Math.min(Math.max(quantity, 1), Math.max(stock, 1));

        document.querySelectorAll('[data-size-option]').forEach((button) => {
            const size = button.dataset.sizeOption;
            const available = variants.some((item) => item.size === size && item.color === selectedColor && item.stock > 0);
            const active = size === selectedSize;
            button.disabled = ! available;
            button.classList.toggle('bg-[#141413]', active);
            button.classList.toggle('text-[#FAF9F6]', active);
            button.classList.toggle('border-[#141413]', active);
        });

        document.querySelectorAll('[data-color-option]').forEach((button) => {
            const color = button.dataset.colorOption;
            const active = color === selectedColor;
            button.classList.toggle('bg-[#141413]', active);
            button.classList.toggle('text-[#FAF9F6]', active);
            button.classList.toggle('border-[#141413]', active);
        });

        const sizeLabel = document.getElementById('selected-size');
        const colorLabel = document.getElementById('selected-color');
        if (sizeLabel && selectedSize) {
            sizeLabel.textContent = selectedSize;
        }
        if (colorLabel && selectedColor) {
            colorLabel.textContent = selectedColor;
        }

        const price = document.getElementById('price-current');
        const compare = document.getElementById('price-compare');
        const save = document.getElementById('price-save');
        if (variant && price) {
            price.textContent = money(variant.price);
        }
        if (variant && compare && save) {
            const discounted = variant.compare_price > variant.price;
            compare.classList.toggle('hidden', ! discounted);
            save.classList.toggle('hidden', ! discounted);
            compare.textContent = money(variant.compare_price);
            save.textContent = `Save ${money(variant.compare_price - variant.price)}`;
        }

        const dot = document.getElementById('stock-dot');
        const label = document.getElementById('stock-label');
        if (dot && label) {
            dot.classList.toggle('bg-emerald-600', stock > 0);
            dot.classList.toggle('bg-rose-600', stock <= 0);
            label.textContent = stock > 0 ? `In Stock — ${stock} ready to ship` : 'Currently Out of Stock';
        }

        if (qtyValue) {
            qtyValue.textContent = String(stock > 0 ? quantity : 0);
        }
        if (buyTotal && variant) {
            buyTotal.textContent = (variant.price * (stock > 0 ? quantity : 0)).toLocaleString();
        }
        if (addButton && variant) {
            addButton.dataset.variantId = String(variant.id);
            addButton.dataset.quantity = String(quantity);
            addButton.disabled = stock < 1;
        }
        const buyNow = document.getElementById('buy-now');
        if (buyNow) {
            buyNow.disabled = stock < 1;
        }

        if (variant?.image) {
            const matchIndex = images.indexOf(variant.image);
            if (matchIndex !== -1) {
                selectedImage = matchIndex;
                renderImage();
            } else if (gallerySlides[selectedImage]) {
                gallerySlides[selectedImage].src = variant.image;
            }
        }
    }

    document.getElementById('prev-image')?.addEventListener('click', prevImage);
    document.getElementById('next-image')?.addEventListener('click', nextImage);
    document.getElementById('open-lightbox')?.addEventListener('click', openLightbox);
    document.getElementById('lightbox-close')?.addEventListener('click', closeLightbox);
    document.getElementById('lightbox-prev')?.addEventListener('click', prevImage);
    document.getElementById('lightbox-next')?.addEventListener('click', nextImage);
    lightbox?.addEventListener('click', (e) => {
        if (e.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', (e) => {
        if (! lightbox || lightbox.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') prevImage();
        if (e.key === 'ArrowRight') nextImage();
    });
    attachSwipe(galleryStage, prevImage, nextImage, openLightbox, galleryTrack);
    attachSwipe(lightboxStage, prevImage, nextImage);
    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            selectedImage = Number(thumb.dataset.index);
            renderImage();
        });
    });

    document.querySelectorAll('[data-size-option]').forEach((button) => {
        button.addEventListener('click', () => {
            selectedSize = button.dataset.sizeOption;
            if (! currentVariant() || currentVariant().stock < 1) {
                const fallback = variants.find((variant) => variant.size === selectedSize && variant.stock > 0);
                if (fallback) {
                    selectedColor = fallback.color;
                }
            }
            quantity = 1;
            renderSelection();
        });
    });

    document.querySelectorAll('[data-color-option]').forEach((button) => {
        button.addEventListener('click', () => {
            selectedColor = button.dataset.colorOption;
            if (! currentVariant() || currentVariant().stock < 1) {
                const fallback = variants.find((variant) => variant.color === selectedColor && variant.stock > 0);
                if (fallback) {
                    selectedSize = fallback.size;
                }
            }
            quantity = 1;
            renderSelection();
        });
    });

    document.getElementById('qty-minus')?.addEventListener('click', () => {
        quantity = Math.max(1, quantity - 1);
        renderSelection();
    });
    document.getElementById('qty-plus')?.addEventListener('click', () => {
        const stock = currentVariant()?.stock || 1;
        quantity = Math.min(stock, quantity + 1);
        renderSelection();
    });

    document.getElementById('buy-now')?.addEventListener('click', (event) => {
        const variant = currentVariant();
        if (! variant || variant.stock < 1) {
            showToast('Choose an available size and color');
            return;
        }
        withButtonLoading(event.currentTarget, async () => {
            const data = await request('/buy-now', {
                body: { variant_id: variant.id, quantity },
            });
            window.location.href = data.redirect;
        });
    });

    document.querySelectorAll('.tab-btn').forEach((button) => {
        button.addEventListener('click', () => {
            const tab = button.dataset.tab;
            document.querySelectorAll('.tab-btn').forEach((item) => {
                item.classList.remove('border-b-2', 'border-[#141413]', 'bg-[#FAF9F6]', 'text-[#141413]');
                item.classList.add('text-stone-500');
            });
            button.classList.add('border-b-2', 'border-[#141413]', 'bg-[#FAF9F6]', 'text-[#141413]');
            button.classList.remove('text-stone-500');
            document.querySelectorAll('.tab-panel').forEach((panel) => panel.classList.add('hidden'));
            document.getElementById(`tab-${tab}`)?.classList.remove('hidden');
        });
    });

    renderImage();
    renderSelection();
}

function refreshFavoriteLabel() {
    const label = document.getElementById('fav-count-label');
    const grid = document.getElementById('favorites-grid');
    if (! label || ! grid) {
        return;
    }
    const count = grid.querySelectorAll('[data-product-card]').length;
    label.textContent = `${count} ${count === 1 ? 'item' : 'items'}`;
}

function initCheckoutPage() {
    const button = document.getElementById('place-order');
    const form = document.getElementById('checkout-form');
    if (! button || ! form) {
        return;
    }

    const manualBox = document.getElementById('checkout-manual-fields');
    const addressRadios = form.querySelectorAll('input[name="address_id"]');
    if (manualBox && addressRadios.length > 0) {
        const syncAddressMode = () => {
            const selected = form.querySelector('input[name="address_id"]:checked')?.value;
            const useManual = selected === 'new';

            manualBox.classList.toggle('hidden', ! useManual);
            manualBox.querySelectorAll('input, select').forEach((el) => {
                el.disabled = ! useManual;
            });

            addressRadios.forEach((radio) => {
                const card = radio.closest('label');
                if (! card) return;
                const isNewOption = radio.value === 'new';
                if (radio.checked) {
                    card.classList.add('border-[#141413]', 'bg-[#FAF9F6]');
                    card.classList.remove('border-stone-200', 'border-stone-300', 'bg-white');
                } else {
                    card.classList.remove('border-[#141413]', 'bg-[#FAF9F6]');
                    card.classList.add(isNewOption ? 'border-stone-300' : 'border-stone-200', 'bg-white');
                }
            });
        };

        addressRadios.forEach((radio) => radio.addEventListener('change', syncAddressMode));
        syncAddressMode();
    }

    button.addEventListener('click', () => {
        if (! form.reportValidity()) {
            showToast('Please fill in all required fields');
            return;
        }

        const payment = document.querySelector('input[name="payment"]:checked')?.value || 'cash-on-delivery';
        const payload = Object.fromEntries(new FormData(form).entries());
        payload.payment = payment;

        withButtonLoading(button, async () => {
            if (typeof window.executeRecaptcha === 'function') {
                payload['g-recaptcha-response'] = await window.executeRecaptcha('checkout');
            }

            document.getElementById('checkout-items')?.classList.add('hidden');
            document.getElementById('checkout-skeleton')?.classList.remove('hidden');
            try {
                const data = await request('/checkout', { body: payload });
                document.getElementById('order-id').textContent = data.order_number;
                const detailLink = document.getElementById('order-detail-link');
                if (detailLink && data.order_url) {
                    detailLink.href = data.order_url;
                    detailLink.classList.remove('hidden');
                    detailLink.classList.add('inline-flex');
                }
                const success = document.getElementById('order-success');
                success?.classList.remove('hidden');
                success?.classList.add('flex');
                updateHeaderCounts(data.cart_count ?? 0, undefined);
                button.dataset.locked = '1';
                showToast('Order placed');
            } finally {
                document.getElementById('checkout-items')?.classList.remove('hidden');
                document.getElementById('checkout-skeleton')?.classList.add('hidden');
            }
        });
    });
}

document.addEventListener('click', (event) => {
    const addButton = event.target.closest('[data-add-to-cart]');
    if (addButton) {
        event.preventDefault();
        const variantId = Number(addButton.dataset.variantId || 0);
        if (! variantId) {
            showToast('This piece is sold out');
            return;
        }
        withButtonLoading(addButton, async () => {
            const data = await request('/cart', {
                body: {
                    variant_id: variantId,
                    quantity: Number(addButton.dataset.quantity || 1),
                },
            });
            applyCartPayload(data);
            showToast(data.message || 'Added to bag');
        });
    }

    const favButton = event.target.closest('[data-toggle-fav]');
    if (favButton) {
        event.preventDefault();
        if (favButton.dataset.busy === '1') {
            return;
        }

        const productId = favButton.dataset.productId;
        const wasActive = favButton.classList.contains('text-rose-600');
        favButton.dataset.busy = '1';
        paintFavorite(favButton, ! wasActive);

        request(`/favorites/${productId}`)
            .then((data) => {
                paintFavorite(favButton, data.active);
                updateHeaderCounts(undefined, data.fav_count);
                if (! data.active) {
                    const card = favButton.closest('[data-product-card]');
                    const grid = document.getElementById('favorites-grid');
                    if (card && grid?.contains(card)) {
                        card.remove();
                        if (grid.querySelectorAll('[data-product-card]').length === 0) {
                            grid.classList.add('hidden');
                            document.getElementById('favorites-empty')?.classList.remove('hidden');
                        }
                        refreshFavoriteLabel();
                    }
                }
                showToast(data.message);
            })
            .catch((error) => {
                paintFavorite(favButton, wasActive);
                showToast(error.message || 'Something went wrong.');
            })
            .finally(() => {
                delete favButton.dataset.busy;
            });
    }

    const qtyButton = event.target.closest('[data-qty-change]');
    if (qtyButton) {
        const next = Number(qtyButton.dataset.quantity) + Number(qtyButton.dataset.delta);
        const stock = Number(qtyButton.dataset.stock || 1);
        if (next < 1) {
            return;
        }
        if (next > stock) {
            showToast('That is all we have in this size');
            return;
        }
        withButtonLoading(qtyButton, async () => {
            setCartLoading(true);
            try {
                const data = await request(`/cart/items/${qtyButton.dataset.qtyChange}`, {
                    method: 'PATCH',
                    body: { quantity: next },
                });
                applyCartPayload(data);
            } finally {
                setCartLoading(false);
            }
        });
    }

    const removeButton = event.target.closest('[data-remove-item]');
    if (removeButton) {
        withButtonLoading(removeButton, async () => {
            setCartLoading(true);
            try {
                const data = await request(`/cart/items/${removeButton.dataset.removeItem}`, { method: 'DELETE' });
                applyCartPayload(data);
                showToast(data.message || 'Removed from bag');
            } finally {
                setCartLoading(false);
            }
        });
    }
});

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (! (form instanceof HTMLFormElement)) {
        return;
    }
    const button = form.querySelector('[type="submit"]');
    if (! button) {
        return;
    }
    if (button.classList.contains('btn-loading')) {
        event.preventDefault();
        return;
    }
    button.classList.add('btn-loading');
});

document.querySelectorAll('[data-social]').forEach((button) => {
    button.addEventListener('click', () => showToast(`${button.dataset.social} login is not connected yet`));
});

function initSubcategoryMarquee() {
    const scroller = document.querySelector('[data-subcat-marquee]');
    if (! scroller) return;

    let paused = false;
    let resumeTimer = null;
    let pos = 0;

    function setupClones() {
        if (scroller.dataset.cloned === '1') return;
        if (scroller.scrollWidth <= scroller.clientWidth + 2) return;

        const originals = [...scroller.children];
        originals.forEach((item) => {
            const clone = item.cloneNode(true);
            clone.setAttribute('aria-hidden', 'true');
            scroller.appendChild(clone);
        });
        scroller.dataset.cloned = '1';
    }

    function pause() {
        clearTimeout(resumeTimer);
        paused = true;
    }

    function resume(delay = 0) {
        clearTimeout(resumeTimer);
        if (delay > 0) {
            resumeTimer = setTimeout(() => {
                pos = scroller.scrollLeft;
                paused = false;
            }, delay);
        } else {
            pos = scroller.scrollLeft;
            paused = false;
        }
    }

    scroller.addEventListener('mouseenter', pause);
    scroller.addEventListener('mouseleave', () => resume());
    scroller.addEventListener('touchstart', pause, { passive: true });
    scroller.addEventListener('touchend', () => resume(800), { passive: true });
    scroller.addEventListener('scroll', () => {
        if (paused) pos = scroller.scrollLeft;
    }, { passive: true });
    window.addEventListener('resize', setupClones);

    setupClones();

    function step() {
        if (! paused && scroller.dataset.cloned === '1') {
            pos += 0.5;
            const half = scroller.scrollWidth / 2;
            if (pos >= half) {
                pos -= half;
            }
            scroller.scrollLeft = pos;
        }
        requestAnimationFrame(step);
    }

    requestAnimationFrame(step);
}

function bindPressFeedback() {
    const selector = 'button, a[href], [role="button"], summary, select, label';
    const presses = new Map();

    const controlFrom = (event) => {
        const origin = event.target instanceof Element ? event.target : event.target?.parentElement;
        if (! origin) {
            return null;
        }

        const field = origin.closest('input, textarea');
        if (field && ! field.matches('input[type="submit"], input[type="button"], input[type="reset"], input[type="checkbox"], input[type="radio"]')) {
            return null;
        }

        const target = origin.closest(selector);

        if (! target || target.matches(':disabled') || target.getAttribute('aria-disabled') === 'true' || target.classList.contains('btn-loading')) {
            return null;
        }

        return target;
    };

    const release = (target, state) => {
        if (! presses.has(target) || presses.get(target) !== state) {
            return;
        }

        presses.delete(target);
        target.classList.remove('is-pressed');
    };

    document.addEventListener('pointerdown', (event) => {
        if (event.button !== 0) {
            return;
        }

        const target = controlFrom(event);
        if (! target) {
            return;
        }

        const state = { at: Date.now(), x: event.clientX, y: event.clientY, pointerId: event.pointerId };
        presses.set(target, state);
        target.classList.remove('is-pressed');
        void target.offsetWidth;
        target.classList.add('is-pressed');
        window.setTimeout(() => release(target, state), 320);
    }, true);

    document.addEventListener('pointermove', (event) => {
        presses.forEach((state, target) => {
            if (state.pointerId !== event.pointerId) {
                return;
            }

            if (Math.hypot(event.clientX - state.x, event.clientY - state.y) > 10) {
                presses.delete(target);
                target.classList.remove('is-pressed');
            }
        });
    }, true);

    document.addEventListener('pointercancel', (event) => {
        presses.forEach((state, target) => {
            if (state.pointerId === event.pointerId) {
                presses.delete(target);
                target.classList.remove('is-pressed');
            }
        });
    }, true);

    document.addEventListener('keydown', (event) => {
        if (event.repeat || (event.key !== 'Enter' && event.key !== ' ' && event.code !== 'Space')) {
            return;
        }

        const target = controlFrom(event);
        if (! target || (target.matches('a[href], summary, select, label') && event.key === ' ')) {
            return;
        }

        target.classList.remove('is-pressed');
        void target.offsetWidth;
        target.classList.add('is-pressed');
        window.setTimeout(() => target.classList.remove('is-pressed'), 280);
    }, true);
}

bindPressFeedback();

function initBlogLoadMore() {
    const button = document.querySelector('[data-blog-more]');
    const grid = document.querySelector('[data-blog-grid]');

    if (! button || ! grid) {
        return;
    }

    button.addEventListener('click', () => {
        withButtonLoading(button, async () => {
            const next = button.dataset.blogMore;

            if (! next) {
                return;
            }

            const nextUrl = new URL(next, window.location.origin);
            const response = await fetch(`${nextUrl.pathname}${nextUrl.search}`, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (! response.ok) {
                throw new Error('Could not load more posts.');
            }

            const data = await response.json();
            grid.insertAdjacentHTML('beforeend', data.html || '');

            if (data.next) {
                button.dataset.blogMore = data.next;
            } else {
                button.remove();
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initCardGalleries();
    initSubcategoryMarquee();
    initInfiniteScroll();
    initBlogLoadMore();
    initProductDetail();
    initCheckoutPage();
});
