import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';

function HelloWorld() {
    return (
        <div className="flex min-h-screen items-center justify-center bg-gray-100">
            <h1 className="text-4xl font-bold text-gray-800">Hello World</h1>
        </div>
    );
}

const container = document.getElementById('helloworld');

if (container) {
    createRoot(container).render(
        <StrictMode>
            <HelloWorld />
        </StrictMode>,
    );
}
