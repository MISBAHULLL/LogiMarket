import React from 'react';
import { createRoot } from 'react-dom/client';
// Optionally import shared styles
import '../css/app.css';

function App() {
  return (
    <div className="p-6 text-gray-800">
      <h1 className="text-2xl font-semibold">React SPA Mounted</h1>
      <p className="mt-2">This is the Laravel-hosted React entry (resources/js/main.tsx).</p>
    </div>
  );
}

const el = document.getElementById('app');
if (el) {
  const root = createRoot(el);
  root.render(<App />);
}
