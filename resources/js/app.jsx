import './bootstrap';
import React from 'react';
import ReactDOM from 'react-dom/client';
import ListaMaquinas from './components/ListaMaquinas';
import '../css/app.css';

const App = () => (
    <div>
        <h2 className="text-center my-6 text-2xl font-bold">Gestión de Máquinas</h2>
        <ListaMaquinas />
    </div>
);

ReactDOM.createRoot(document.getElementById('root')).render(<App />);
