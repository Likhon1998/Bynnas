import React from 'react';
import { createRoot } from 'react-dom/client';
import App from './App.jsx';
import { SiteProvider } from './site/SiteContext.jsx';
import './styles/variables.css';
import './styles/global.css';
import './styles/sections.css';
import './styles/products-scroll.css';
import './styles/responsive.css';

class ErrorBoundary extends React.Component {
    constructor(props) {
        super(props);
        this.state = { error: null };
    }

    static getDerivedStateFromError(error) {
        return { error };
    }

    componentDidCatch(error) {
        console.error(error);
    }

    render() {
        if (this.state.error) {
            return (
                <div className="boot" style={{ maxWidth: 420, margin: '12vh auto', padding: 24 }}>
                    <p style={{ margin: '0 0 12px', letterSpacing: '0.04em' }}>Something went wrong loading this page.</p>
                    <button
                        type="button"
                        onClick={() => window.location.assign('#/')}
                        style={{
                            appearance: 'none',
                            border: 0,
                            borderRadius: 999,
                            padding: '12px 18px',
                            font: 'inherit',
                            fontWeight: 700,
                            cursor: 'pointer',
                            color: '#fff',
                            background: 'linear-gradient(135deg, #2e31ff, #7c3aed)',
                        }}
                    >
                        Return home
                    </button>
                </div>
            );
        }
        return this.props.children;
    }
}

const rootEl = document.getElementById('root');
const bootEl = document.getElementById('boot');

if (rootEl) {
    // Ensure React owns an empty container (avoids removeChild clashes with boot HTML).
    rootEl.replaceChildren();
    createRoot(rootEl).render(
        <ErrorBoundary>
            <SiteProvider>
                <App />
            </SiteProvider>
        </ErrorBoundary>,
    );
    // Drop the static boot splash after React paints.
    requestAnimationFrame(() => {
        requestAnimationFrame(() => bootEl?.remove());
    });
}
