export const navigationItems = [
    { label: "Home", href: route("home", undefined, false) },
    { label: "Products", href: route("products.index", undefined, false) },
    { label: "Contact", href: route("contact.index", undefined, false) },
];

export const footerLinkGroups = [
    {
        title: "Customer Service",
        links: [
            { label: "Contact Us", href: route("contact.index") },
            { label: "Shipping & Delivery", href: "#" },
            { label: "Returns", href: "#" },
            { label: "Track Order", href: "#" },
        ],
    },
    {
        title: "Information",
        links: [
            { label: "About Us", href: "#" },
            { label: "Privacy Policy", href: "#" },
            { label: "Terms of Service", href: "#" },
            { label: "FAQ", href: "#" },
        ],
    },
];

export const socialLinks = [
    { label: "Instagram", href: "https://instagram.com" },
    { label: "Facebook", href: "https://facebook.com" },
    { label: "X", href: "https://x.com" },
    { label: "YouTube", href: "https://youtube.com" },
];
