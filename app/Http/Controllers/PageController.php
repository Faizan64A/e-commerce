<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function sizeGuide(): View
    {
        return view('pages.size-guide');
    }

    public function shipping(): View
    {
        return view('pages.shipping');
    }

    public function returns(): View
    {
        return view('pages.returns');
    }

    public function privacy(): View
    {
        return view('pages.legal', [
            'title' => 'Privacy Policy',
            'intro' => 'How Revecart collects, uses, stores, and safeguards your personal information when you shop with us.',
            'updatedAt' => 'November 2026',
            'sections' => [
                [
                    'heading' => 'Information We Collect',
                    'body' => 'When you browse Revecart, create an account, or place an order, we collect only the information needed to deliver a smooth and secure shopping experience.',
                    'points' => [
                        'Contact & delivery details: your full name, email address, phone number, street address, city, province, and postal code.',
                        'Order & transaction history: items purchased, selected sizes/colors, payment method, and order status updates.',
                        'Account & preference data: saved addresses, wishlist items, and product reviews you choose to submit.',
                    ],
                ],
                [
                    'heading' => 'How We Use Your Information',
                    'body' => 'Your data is used strictly to fulfill your orders, communicate important updates, and improve our store.',
                    'points' => [
                        'Processing, confirming, and delivering orders across Pakistan.',
                        'Sending automated order confirmation and status update emails.',
                        'Responding to customer support inquiries via email, contact forms, or WhatsApp.',
                        'Preventing fraudulent transactions and maintaining site security.',
                    ],
                ],
                [
                    'heading' => 'Data Protection & Third-Party Sharing',
                    'body' => 'We never sell or rent your personal information to third parties. Information is shared only with trusted courier partners and payment providers strictly as required to complete your delivery or payment.',
                ],
                [
                    'heading' => 'Your Rights & Control',
                    'body' => 'You can view or update your profile details and saved delivery addresses anytime from your account page. To request deletion of your account data or ask privacy questions, contact us at support@revecart.com.',
                ],
            ],
        ]);
    }

    public function terms(): View
    {
        return view('pages.legal', [
            'title' => 'Terms of Service',
            'intro' => 'The terms and conditions governing your use of the Revecart website and every order placed with us.',
            'updatedAt' => 'November 2026',
            'sections' => [
                [
                    'heading' => 'Use of Our Store',
                    'body' => 'By accessing or purchasing from Revecart, you agree to provide accurate contact and shipping information and to use this website only for lawful personal shopping.',
                ],
                [
                    'heading' => 'Pricing, Stock & Order Acceptance',
                    'body' => 'All prices on Revecart are listed in Pakistani Rupees (PKR). While we strive to keep stock counts and pricing accurate, we reserve the right to cancel or adjust an order if an item becomes unavailable or contains a pricing error.',
                    'points' => [
                        'Supported payment methods include Cash on Delivery (COD), JazzCash, and EasyPaisa.',
                        'Order confirmation emails are sent automatically once your order is placed.',
                        'If an order is cancelled before dispatch, any reserved stock is restored.',
                    ],
                ],
                [
                    'heading' => 'Shipping & Delivery',
                    'body' => 'We deliver nationwide across Pakistan. Estimated delivery timelines depend on your city and province, and you can track your order status anytime using your Order ID on our Track Order page.',
                ],
                [
                    'heading' => 'Returns & Exchanges',
                    'body' => 'Eligible unused items with original tags and packaging may be returned or exchanged within our return window as outlined on our Returns & Exchanges page.',
                ],
                [
                    'heading' => 'Intellectual Property & Updates',
                    'body' => 'All Revecart branding, product photography, descriptions, and site designs belong to Revecart and may not be reproduced commercially without written permission. We may update these terms periodically, and continued use of the site constitutes acceptance of the updated terms.',
                ],
            ],
        ]);
    }

    public function cookies(): View
    {
        return view('pages.legal', [
            'title' => 'Cookie Policy',
            'intro' => 'How Revecart uses cookies and browser storage to keep your shopping bag, session, and preferences working smoothly.',
            'updatedAt' => 'November 2026',
            'sections' => [
                [
                    'heading' => 'What Are Cookies?',
                    'body' => 'Cookies are small text files stored by your browser when you visit a website. They help remember your session, keep items in your shopping bag, and protect forms from unauthorized submissions.',
                ],
                [
                    'heading' => 'Essential Cookies We Use',
                    'body' => 'Revecart uses essential cookies required for core storefront functionality:',
                    'points' => [
                        'Session & authentication cookies: keep you signed in securely as you browse.',
                        'CSRF security tokens: protect checkout, login, and profile forms against cross-site request forgery.',
                        'Shopping bag & guest session identifiers: preserve your cart items across page reloads.',
                    ],
                ],
                [
                    'heading' => 'Managing Your Cookie Preferences',
                    'body' => 'You can clear or block cookies anytime through your browser settings. Please note that disabling essential cookies may prevent features like the shopping bag, checkout, and account login from working properly.',
                ],
                [
                    'heading' => 'Updates to This Policy',
                    'body' => 'If we introduce additional preferences or analytics tools in the future, we will update this Cookie Policy accordingly.',
                ],
            ],
        ]);
    }
}
