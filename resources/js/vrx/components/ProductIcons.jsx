/** Shared product icons for nav, suite, and detail tabs. */
export const productMeta = {
    hospital: { short: 'Hospital', industry: 'Healthcare', accent: '#0ea5e9', url: 'https://hospital.bynnas.com/' },
    online: { short: 'Online', industry: 'E-commerce', accent: '#f97316', url: 'https://online.bynnas.com/' },
    trade: { short: 'Trade', industry: 'B2B Sales', accent: '#6366f1', url: 'https://trade.bynnas.com/' },
    audit: { short: 'Audit', industry: 'Audit & NGO', accent: '#2563eb', url: 'https://audit.bynnas.com/' },
    restora: { short: 'Restora', industry: 'Hospitality', accent: '#c59d3f', url: 'https://restora.bynnas.com/' },
    veenso: { short: 'Veenso', industry: 'Portfolio', accent: '#8b5cf6', url: 'https://veenso.com/' },
};

export const productIcons = {
    hospital: (
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M4 20V8l8-4 8 4v12" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinejoin="round" />
            <path d="M10 20v-6h4v6M12 8v5M9.5 10.5h5" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
        </svg>
    ),
    online: (
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="5" width="18" height="12" rx="2" fill="none" stroke="currentColor" strokeWidth="1.6" />
            <path d="M8 21h8M12 17v4" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
            <path d="M7 9h5l1.5 2H17" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" />
        </svg>
    ),
    trade: (
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M4 18V9l4-3h8l4 3v9" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinejoin="round" />
            <path d="M8 18v-5h8v5M9 7V5h6v2" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
            <path d="M10 15h4" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" />
        </svg>
    ),
    audit: (
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M8 3h6l4 4v14H8a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinejoin="round" />
            <path d="M14 3v4h4M9 12h6M9 16h4" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" />
            <path d="M9 8.5l1.2 1.2L12.5 7" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" />
        </svg>
    ),
    restora: (
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M8 3v7a2 2 0 0 0 2 2v9M8 7h4" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
            <path d="M16 3v18M16 3c2 2 2 5 0 7" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
        </svg>
    ),
    veenso: (
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M5 19L12 5l7 14" fill="none" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round" />
            <path d="M8.5 14h7" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
        </svg>
    ),
};

export function productShort(product) {
    if (!product) return '';
    return (
        product.short ||
        product.short_name ||
        productMeta[product.id]?.short ||
        String(product.title || '')
            .replace(/^Bynnas\s+/i, '')
            .trim()
    );
}

export function productIndustry(product) {
    if (!product) return '';
    return product.industry || product.kicker || productMeta[product.id]?.industry || '';
}

export function productAccent(product) {
    if (!product) return '#7c3aed';
    return product.accent || productMeta[product.id]?.accent || '#7c3aed';
}

export function productUrl(product) {
    if (!product) return null;
    return product.url || productMeta[product.id]?.url || null;
}

export function productHref(product) {
    return `#/products/${product?.id}`;
}
