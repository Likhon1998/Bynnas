import { useSiteData } from '../site/SiteContext.jsx';

const defaultSteps = [
    { n: '01', title: 'Discover', text: 'We study your workflows, constraints, and success criteria with the people who do the work.' },
    { n: '02', title: 'Architect', text: 'We define screens, roles, data models, and integrations before development begins.' },
    { n: '03', title: 'Build', text: 'Engineering proceeds with structured reviews so delivery stays aligned with your operation.' },
    { n: '04', title: 'Deploy', text: 'We prepare hosting, migrate data, and manage go-live with a clear cutover plan.' },
    { n: '05', title: 'Enable', text: 'Teams are trained on the live system with role-based scenarios, not generic demos.' },
    { n: '06', title: 'Support', text: 'Updates, monitoring, and responsive assistance continue after launch.' },
];

export default function Process() {
    const site = useSiteData();
    const process = site.process || {};
    const steps = site.processSteps?.length ? site.processSteps : defaultSteps;

    return (
        <section id="process" className="process">
            <div className="process-copy">
                <span className="section-kicker">{process.kicker || 'Delivery method'}</span>
                <h2>{process.title || 'A clear path from discovery to support.'}</h2>
                <p>
                    {process.description || 'Transparent stages, defined ownership, and predictable delivery from first conversation through ongoing care.'}
                </p>
            </div>
            <ol className="process-timeline">
                {steps.map((step) => (
                    <li key={step.n || step.title} className="process-step">
                        <span className="process-step__marker" aria-hidden="true">
                            <span className="process-step__icon" />
                        </span>
                        <div className="process-step__body">
                            <span className="process-step__n">{step.n}</span>
                            <h3>{step.title}</h3>
                            <p>{step.text}</p>
                        </div>
                    </li>
                ))}
            </ol>
        </section>
    );
}
