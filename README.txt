GO SOLUTIONS - MULTI-PAGE PHP WEBSITE

PAGES
- index.php: Homepage with autoplay video hero, About, What We Do, 8 product cards (4 columns x 2 rows on desktop), Why Choose Us, FAQ accordion, testimonial layout, enquiry form, and auto-scrolling client-logo placeholder strip.
- about.php: Separate About Us page.
- products.php: Separate product listing page. Product cards intentionally use href="#" as requested.
- gallery.php: Our Gallery page (replaces Our Divisions in navigation).
- contact.php: Contact page and enquiry form.
- header.php / footer.php: Shared site-wide header and footer.

SETUP
1. Upload the complete folder to PHP-enabled hosting (PHP 7.4+ recommended).
2. Keep the assets folder and PHP files in the same directory.
3. Set up PHP mail() or SMTP on your hosting for contact form delivery. If mail() is unavailable, the page displays a configuration message and provides direct phone/email details.

BRAND
The exact logo image supplied in chat is included unchanged at assets/images/go-solutions-logo.webp. Brand colours: blue #355696, orange #E57334, navy #183B63.

MEDIA / CONTENT NOTES
The hero video is muted, autoplay, loop and playsinline (muted is required by most browsers for autoplay). Images currently use illustrative industrial photography from Unsplash, not verified original GO Solutions product photographs. Replace these image URLs with approved company product/facility photos before publishing if exact company-owned visuals are required. Client logo strip contains editable placeholders, not real client identities; replace with approved client logo files. Testimonial cards are clearly marked as content slots and must be replaced with genuine approved customer reviews before publication.

CONTACT
Phone: +91 99972 00020 / +91 120-4994822
Email: info@gosolutions.co.in
Address shown: SD 488, Shastri Nagar, Ghaziabad, Uttar Pradesh, India

<nav class="main-nav" id="main-navigation" aria-label="Main navigation">
                <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a><a class="<?= $currentPage === 'about.php' ? 'active' : '' ?>" href="about.php">About Us</a><a class="<?= $currentPage === 'products.php' ? 'active' : '' ?>" href="products.php">Products</a><a class="<?= $currentPage === 'gallery.php' ? 'active' : '' ?>" href="gallery.php">Our Gallery</a><a class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact Us</a><a class="nav-cta" href="contact.php">Get a Quote <span>↗</span></a>
            </nav>
