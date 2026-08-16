/**
 * app.js — ReciTec MVP
 * Maneja el envío asincrónico del formulario principal y
 * actualiza el DOM con la respuesta de la IA devuelta por el backend.
 */

document.addEventListener("DOMContentLoaded", () => {
 const formulario = document.getElementById("formulario-recitec");
 const contenedor = document.getElementById("resultado-ia");
 const spanRecomen = document.getElementById("res-recomendacion");
 const spanImpacto = document.getElementById("res-impacto");
 const mensajeError = document.getElementById("mensaje-error");

 if (!formulario || !contenedor || !spanRecomen || !spanImpacto) {
   console.error("ReciTec: faltan elementos del DOM");
   return;
 }

 formulario.addEventListener("submit", async (event) => {
   event.preventDefault();

   const botonEnviar = formulario.querySelector('button[type="submit"]');
   const textoOriginal = botonEnviar ? botonEnviar.textContent : "Analizar con IA";

   try {
     const datos = new FormData(formulario);

     if (botonEnviar) {
       botonEnviar.disabled = true;
       botonEnviar.textContent = "Analizando...";
     }

     contenedor.style.display = "none";
     if (mensajeError) {
       mensajeError.textContent = "";
       mensajeError.hidden = true;
     }

     const respuesta = await fetch("procesar.php", {
       method: "POST",
       body: datos,
     });

     if (!respuesta.ok) {
       throw new Error(`Error del servidor: ${respuesta.status} ${respuesta.statusText}`);
     }

     const resultado = await respuesta.json();
     if (resultado.error) {
       throw new Error(resultado.error);
     }

     spanRecomen.textContent = resultado.recomendacion || "No se obtuvo recomendación.";
     spanImpacto.textContent = resultado.impacto || "No se obtuvo impacto estimado.";
     contenedor.style.display = "block";
     contenedor.scrollIntoView({ behavior: "smooth", block: "start" });
   } catch (error) {
     console.error("ReciTec: Falló el análisis del dispositivo.", error);

     if (mensajeError) {
       mensajeError.textContent = error.message || "Ocurrió un error al procesar tu solicitud.";
       mensajeError.hidden = false;
     } else {
       alert("Ocurrió un error al procesar tu solicitud. Por favor, intentá de nuevo.");
     }
   } finally {
     if (botonEnviar) {
       botonEnviar.disabled = false;
       botonEnviar.textContent = textoOriginal;
     }
   }
 });
});