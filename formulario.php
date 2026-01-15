
<form method="POST" action="procesar_contacto.php" style="margin-top: 1.5rem;">
    <div style="margin-bottom: 1rem;">
        <label for="nombre" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">
            Nombre completo:
        </label>
        <input 
            type="text" 
            id="nombre" 
            name="nombre" 
            required
            style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
            placeholder="Ingrese su nombre completo"
        >
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">
            Correo electrónico:
        </label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            required
            style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;"
            placeholder="ejemplo@correo.com"
        >
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label for="mensaje" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">
            Mensaje (opcional):
        </label>
        <textarea 
            id="mensaje" 
            name="mensaje" 
            rows="4"
            style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem; resize: vertical;"
            placeholder="Escriba su mensaje aquí..."
        ></textarea>
    </div>
    
    <button 
        type="submit" 
        style="background-color: #27ae60; color: white; padding: 0.75rem 2rem; border: none; border-radius: 5px; cursor: pointer; font-size: 1rem; font-weight: bold;"
        onmouseover="this.style.backgroundColor='#229954'"
        onmouseout="this.style.backgroundColor='#27ae60'"
    >
        Enviar Mensaje
    </button>
</form>

<div style="margin-top: 1.5rem; padding: 1rem; background-color: #e8f4f8; border-left: 4px solid #3498db; border-radius: 4px;">
    <p style="margin: 0; color: #2c3e50;">
        <strong>Información:</strong> Este formulario utiliza el método POST para enviar los datos de forma segura al servidor.
    </p>
</div>