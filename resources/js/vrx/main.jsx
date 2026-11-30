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
            return <p className="boot">{String(this.state.error.message || this.state.error)}</p>;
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
