import React, { useEffect, useState } from 'react';

function ListaMaquinas() {
  const [maquinas, setMaquinas] = useState([]);
  const [nombre, setNombre] = useState('');
  const [coeficiente, setCoeficiente] = useState('');
  const [editando, setEditando] = useState(null);

  const cargarMaquinas = () => { // CARGA LAS MÁQUINAS DESDE LA API
    fetch('http://localhost:8000/api/maquinas')
      .then(res => res.json())
      .then(data => setMaquinas(data))
      .catch(err => console.error(err));
  };

  useEffect(() => {
    cargarMaquinas();
  }, []);

  const handleCrear = (e) => { // MANEJADOR DEL ENVÍO DEL FORMULARIO PARA CREAR UNA NUEVA MÁQUINA
    e.preventDefault();

    fetch('http://localhost:8000/api/maquinas', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ nombre, coeficiente }),
    })
      .then(res => res.json())
      .then(() => {
        setNombre('');
        setCoeficiente('');
        cargarMaquinas();
      })
      .catch(err => console.error(err));
  };

  const handleEditar = (e) => { // MANEJADOR DEL ENVÍO DEL FORMULARIO PARA EDITAR UNA MÁQUINA
    e.preventDefault();

    fetch(`http://localhost:8000/api/maquinas/${editando.id}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ nombre, coeficiente }),
    })
      .then(res => res.json())
      .then(() => {
        setNombre('');
        setCoeficiente('');
        setEditando(null);
        cargarMaquinas();
      })
      .catch(err => console.error(err));
  };

  const eliminarMaquina = (id) => { // MANEJADOR PARA ELIMINAR UNA MÁQUINA
    if (!confirm('¿Estás seguro de eliminar esta máquina?')) return;

    fetch(`http://localhost:8000/api/maquinas/${id}`, {
      method: 'DELETE',
    })
      .then(() => {
        cargarMaquinas();
      })
      .catch(err => console.error(err));
  };

  const iniciarEdicion = (maquina) => { // INICIA EL PROCESO DE EDICIÓN DE UNA MÁQUINA
    setEditando(maquina);
    setNombre(maquina.nombre);
    setCoeficiente(maquina.coeficiente);
  };

  const cancelarEdicion = () => { // CANCELA EL PROCESO DE EDICIÓN
    setEditando(null);
    setNombre('');
    setCoeficiente('');
  };

  return ( // INTERFAZ DE USUARIO PARA CREAR Y LISTAR MÁQUINAS
    <div className="max-w-4xl mx-auto p-4">
      <h2 className="text-xl font-bold mb-4">{editando ? 'Editar Máquina' : 'Crear Nueva Máquina'}</h2>

      <form onSubmit={editando ? handleEditar : handleCrear} className="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <input
          type="text"
          placeholder="Nombre"
          value={nombre}
          onChange={(e) => setNombre(e.target.value)}
          required
          className="border rounded p-2"
        />
        <input
          type="number"
          step="0.01"
          placeholder="Coeficiente"
          value={coeficiente}
          onChange={(e) => setCoeficiente(e.target.value)}
          required
          className="border rounded p-2"
        />
        <div className="flex gap-2">
          <button type="submit" className="bg-blue-500 text-white px-4 py-2 rounded">
            {editando ? 'Guardar' : 'Crear'}
          </button>
          {editando && (
            <button onClick={cancelarEdicion} type="button" className="bg-gray-500 text-white px-4 py-2 rounded">
              Cancelar
            </button>
          )}
        </div>
      </form>

      <h2 className="text-xl font-bold mb-2">Lista de Máquinas</h2>
      <table className="w-full table-auto border border-gray-300">
        <thead className="bg-gray-100">
          <tr>
            <th className="border px-4 py-2">ID</th>
            <th className="border px-4 py-2">Nombre</th>
            <th className="border px-4 py-2">Coeficiente</th>
            <th className="border px-4 py-2">Acciones</th>
          </tr>
        </thead>
        <tbody>
          {maquinas.map((m) => (
            <tr key={m.id} className="hover:bg-gray-50">
              <td className="border px-4 py-2">{m.id}</td>
              <td className="border px-4 py-2">{m.nombre}</td>
              <td className="border px-4 py-2">{m.coeficiente}</td>
              <td className="border px-4 py-2 space-x-2">
                <button
                  onClick={() => iniciarEdicion(m)}
                  className="bg-green-400 text-black px-3 py-1 rounded"
                >
                  Editar
                </button>
                <button
                  onClick={() => eliminarMaquina(m.id)}
                  className="bg-red-500 text-white px-3 py-1 rounded"
                >
                  Eliminar
                </button>
              </td>
            </tr>
          ))}
          {maquinas.length === 0 && (
            <tr>
              <td colSpan="4" className="text-center p-4 text-gray-500">
                No hay máquinas registradas.
              </td>
            </tr>
          )}
        </tbody>
      </table>
    </div>
  );
}

export default ListaMaquinas; // EXPORTA EL COMPONENTE ListaMaquinas
