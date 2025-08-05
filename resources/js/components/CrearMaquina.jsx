import React, { useState } from 'react';

function CrearMaquina() {
    const [nombre, setNombre] = useState('');
    const [coeficiente, setCoeficiente] = useState('');

    const handleSubmit = (e) => { // MANEJADOR DEL ENVÍO DEL FORMULARIO
        e.preventDefault();

        fetch('http://localhost:8000/api/maquinas', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ nombre, coeficiente }), // ENVÍA LOS DATOS DE LA NUEVA MÁQUINA
        })
            .then(res => res.json()) // CONVIERTE LA RESPUESTA A JSON
            .then(data => { 
                alert('Máquina creada');
                setNombre('');
                setCoeficiente('');
            })
            .catch(err => console.error(err)); // MANEJA ERRORES
    };

    return ( // FORMULARIO PARA CREAR UNA NUEVA MÁQUINA
        <form onSubmit={handleSubmit}>
            <h2>Crear Máquina</h2>
            <input
                type="text"
                placeholder="Nombre"
                value={nombre}
                onChange={(e) => setNombre(e.target.value)}
                required
            />
            <input
                type="number"
                step="0.01"
                placeholder="Coeficiente"
                value={coeficiente}
                onChange={(e) => setCoeficiente(e.target.value)}
                required
            />
            <button type="submit">Crear</button>
        </form>
    );
}

export default CrearMaquina; // EXPORTA EL COMPONENTE CrearMaquina
