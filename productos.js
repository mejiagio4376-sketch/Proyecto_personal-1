const frmRegistro = document.getElementById("frmRegistro");
if (frmRegistro) {
    frmRegistro.addEventListener("submit", async function (e) {
        e.preventDefault();
        const datos = new FormData(this);

        try {
            const respuesta = await fetch(
                "../Controlador/controlador.php?accion=registrar",
                {
                    method: "POST",
                    body: datos,
                }
            );
            
            const mensaje = await respuesta.json();
            
            if (mensaje.estado === "ok") {
                // Cerrar el modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('modalRegistro'));
                if (modal) {
                    modal.hide();
                }
                
                Swal.fire({
                    title: "¡Éxito!",
                    text: mensaje.mensaje,
                    icon: "success",
                    confirmButtonColor: "#667eea"
                }).then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    title: "Error",
                    text: mensaje.mensaje,
                    icon: "error",
                    confirmButtonColor: "#667eea"
                });
            }
        } catch (error) {
            Swal.fire({
                title: "Error!",
                text: "Error inesperado: " + error.message,
                icon: "error",
                confirmButtonColor: "#667eea"
            });
        }
    });
}

// Actualizar producto
const frmActualizar = document.getElementById("frmActualizar");
if (frmActualizar) {
    frmActualizar.addEventListener("submit", async function (e) {
        e.preventDefault();
        const datos = new FormData(this);

        try {
            const respuesta = await fetch(
                "../Controlador/controlador.php?accion=actualizar",
                {
                    method: "POST",
                    body: datos,
                }
            );
            
            const mensaje = await respuesta.json();
            
            if (mensaje.estado === "ok") {
                Swal.fire({
                    title: "¡Éxito!",
                    text: mensaje.mensaje,
                    icon: "success",
                    confirmButtonColor: "#667eea"
                }).then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    title: "Error",
                    text: mensaje.mensaje,
                    icon: "error",
                    confirmButtonColor: "#667eea"
                });
            }
        } catch (error) {
            Swal.fire({
                title: "Error!",
                text: "Error inesperado: " + error.message,
                icon: "error",
                confirmButtonColor: "#667eea"
            });
        }
    });
}

// Eliminar producto
function eliminarProducto(id) {
    Swal.fire({
        title: "¿Estás seguro?",
        text: "Esta acción eliminará el producto permanentemente.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#667eea",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const datos = new FormData();
                datos.append("id_eliminar", id);

                const respuesta = await fetch(
                    "../Controlador/controlador.php",
                    {
                        method: "POST",
                        body: datos,
                    }
                );
                
                const mensaje = await respuesta.json();
                
                if (mensaje.estado === "ok") {
                    Swal.fire({
                        title: "¡Eliminado!",
                        text: mensaje.mensaje,
                        icon: "success",
                        confirmButtonColor: "#667eea"
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: mensaje.mensaje,
                        icon: "error",
                        confirmButtonColor: "#667eea"
                    });
                }
            } catch (error) {
                Swal.fire({
                    title: "Error!",
                    text: "Error inesperado: " + error.message,
                    icon: "error",
                    confirmButtonColor: "#667eea"
                });
            }
        }
    });
}

// Editar producto - cargar datos en el modal
async function editarProducto(id) {
    try {
        const respuesta = await fetch(
            `../Controlador/controlador.php?accion=obtener&id=${id}`,
            {
                method: "GET"
            }
        );
        
        const resultado = await respuesta.json();
        
        if (resultado.estado === "ok") {
            const producto = resultado.producto;
            
            // Llenar el formulario del modal
            document.getElementById("edit_id").value = producto.id_prod;
            document.getElementById("edit_nombre").value = producto.nom_prod;
            document.getElementById("edit_tipo").value = producto.tipo_prod;
            document.getElementById("edit_precio").value = producto.precio_prod;
            document.getElementById("edit_stock").value = producto.stock_prod;
            document.getElementById("edit_proveedor").value = producto.proveedor;
            document.getElementById("edit_nit").value = producto.nit_prov;
            document.getElementById("edit_telefono").value = producto.tel_prov;
            document.getElementById("edit_email").value = producto.email_prov;
            
            // Mostrar el modal
            const modal = new bootstrap.Modal(document.getElementById('modalActualizar'));
            modal.show();
        } else {
            Swal.fire({
                title: "Error",
                text: resultado.mensaje,
                icon: "error",
                confirmButtonColor: "#667eea"
            });
        }
    } catch (error) {
        Swal.fire({
            title: "Error!",
            text: "Error al cargar los datos: " + error.message,
            icon: "error",
            confirmButtonColor: "#667eea"
        });
    }
}