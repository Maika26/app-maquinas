import React, { useState } from 'react';

function EditarMaquina({ maquina, onSuccess, onCancel }) {
    const [nombre, setNombre] = useState(maquina.nombre);
    const [coeficiente, setCoeficiente] = useState(maquina.coeficiente);

    const handleSubmit = (e) => { // MANEJADOR DEL ENVÍO DEL FORMULARIO
        e.preventDefault();

        fetch(`http://localhost:8000/api/maquinas/${maquina.id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ nombre, coeficiente }), // ENVÍA LOS DATOS ACTUALIZADOS DE LA MÁQUINA
        })
            .then(res => res.json()) // CONVIERTE LA RESPUESTA A JSON
            .then(() => {
                alert('Máquina actualizada');
                onSuccess();
            })
            .catch(err => console.error(err)); // MANEJA ERRORES
    };

    return ( // FORMULARIO PARA EDITAR UNA MÁQUINA
        <form onSubmit={handleSubmit}>
            <h3>Editar Máquina</h3>
            <input
                type="text"
                value={nombre}
                onChange={(e) => setNombre(e.target.value)}
                required
            />
            <input
                type="number"
                step="0.01"
                value={coeficiente}
                onChange={(e) => setCoeficiente(e.target.value)}
                required
            />
            <button type="submit">Actualizar</button>
            <button type="button" onClick={onCancel}>Cancelar</button>
        </form>
    );
}

export default EditarMaquina; // EXPORTA EL COMPONENTE EditarMaquina
