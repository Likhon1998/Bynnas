export default function BynnasLogo({ size = 'hero' }) {
    return (
        <div className={`bynnas-logo bynnas-logo--${size}`} aria-label="Bynnas">
            <img className="bynnas-logo__full" src="/images/bynnas-mark.png?v=3" alt="Bynnas" loading="eager" decoding="async" fetchpriority="high" />
        </div>
    );
}
