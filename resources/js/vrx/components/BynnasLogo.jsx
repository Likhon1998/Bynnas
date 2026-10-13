export default function BynnasLogo({ size = 'hero' }) {
    return (
        <div className={`bynnas-logo bynnas-logo--${size}`} aria-label="Bynnas">
            <img className="bynnas-logo__mark" src="/images/bynnas-logo.png" alt="Bynnas" />
            <p className="bynnas-logo__word">BYNNAS</p>
            <p className="bynnas-logo__tag">IT SOLUTIONS</p>
        </div>
    );
}
