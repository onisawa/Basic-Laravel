import { Link } from '@inertiajs/react';

export default function Layout({ children }) {
    return (
        <main>
            <header>
                <Link href="/about">Home</Link>
                <Link href={'/about'} viewTransition>
                    About
                </Link>
                <Link href="/contact">Contact</Link>
            </header>
            <article>{children}</article>
        </main>
    );
};
