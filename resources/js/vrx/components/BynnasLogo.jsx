export default function BynnasLogo({ size = 'hero' }) {
    return (
        <div className={`bynnas-logo bynnas-logo--${size}`} aria-label="Bynnas">
            <img className="bynnas-logo__full" src="/images/bynnas-logo.png?v=13" alt="Bynnas" loading="eager" decoding="async" fetchpriority="high" />
        </div>
    );
}
