document.addEventListener("DOMContentLoaded", function () {
  const modalAgregar = document.getElementById("modalAgregar");
  const modalQuitar = document.getElementById("modalQuitar");
  const modalVender = document.getElementById("modalVender");

  if (modalAgregar) {
    modalAgregar.addEventListener("show.bs.modal", function (event) {
      const button = event.relatedTarget;
      const productoId = button.getAttribute("data-producto-id");
      const productoNombre = button.getAttribute("data-producto-nombre");

      const modal = this;
      modal.querySelector("#agregar_producto_id").value = productoId;
      modal.querySelector("#agregar_producto_nombre").value = productoNombre;
      modal.querySelector("#agregar_cantidad").value = "";
      modal.querySelector("#agregar_cantidad").focus();
    });
  }

  if (modalQuitar) {
    modalQuitar.addEventListener("show.bs.modal", function (event) {
      const button = event.relatedTarget;
      const productoId = button.getAttribute("data-producto-id");
      const productoNombre = button.getAttribute("data-producto-nombre");

      const modal = this;
      modal.querySelector("#quitar_producto_id").value = productoId;
      modal.querySelector("#quitar_producto_nombre").value = productoNombre;
      modal.querySelector("#quitar_cantidad").value = "";
      modal.querySelector("#quitar_cantidad").focus();
    });
  }

  if (modalVender) {
    modalVender.addEventListener("show.bs.modal", function (event) {
      const button = event.relatedTarget;
      const productoId = button.getAttribute("data-producto-id");
      const productoNombre = button.getAttribute("data-producto-nombre");
      const productoPrecio = parseFloat(
        button.getAttribute("data-producto-precio")
      );

      const modal = this;
      modal.querySelector("#vender_producto_id").value = productoId;
      modal.querySelector("#vender_producto_nombre").value = productoNombre;
      modal.querySelector("#vender_precio").value =
        "$" + productoPrecio.toFixed(2);
      modal.querySelector("#vender_cantidad").value = "";
      modal.querySelector("#vender_total").value = "$0.00";

      const cantidadInput = modal.querySelector("#vender_cantidad");
      const totalInput = modal.querySelector("#vender_total");

      cantidadInput.addEventListener("input", function () {
        const cantidad = parseInt(this.value) || 0;
        const total = cantidad * productoPrecio;
        totalInput.value = "$" + total.toFixed(2);
      });

      cantidadInput.focus();
    });
  }

  const forms = document.querySelectorAll("form");
  forms.forEach((form) => {
    form.addEventListener("submit", function (event) {
      const cantidadInput = form.querySelector('input[name="cantidad"]');
      if (cantidadInput) {
        const cantidad = parseInt(cantidadInput.value);
        if (!cantidad || cantidad <= 0) {
          event.preventDefault();
          alert("¡Oye! Necesitas ingresar una cantidad válida mayor a 0.");
          cantidadInput.focus();
          return false;
        }
      }
    });
  });

  const alerts = document.querySelectorAll(".alert");
  alerts.forEach((alert) => {
    setTimeout(() => {
      const alertInstance = new bootstrap.Alert(alert);
      alertInstance.close();
    }, 5000);
  });

  const statsCards = document.querySelectorAll(".card");
  statsCards.forEach((card) => {
    card.addEventListener("mouseenter", function () {
      this.style.transform = "translateY(-8px)";
    });

    card.addEventListener("mouseleave", function () {
      this.style.transform = "translateY(0)";
    });
  });

  const submitButtons = document.querySelectorAll('button[type="submit"]');
  submitButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const originalText = this.innerHTML;
      this.innerHTML =
        '<i class="fas fa-spinner fa-spin me-2"></i>Procesando...';

      setTimeout(() => {
        this.innerHTML = originalText;
      }, 2000);
    });
  });

  document.addEventListener("keydown", function (event) {
    if (event.key === "Enter") {
      const activeModal = document.querySelector(".modal.show");
      if (activeModal) {
        const submitButton = activeModal.querySelector('button[type="submit"]');
        if (submitButton && !submitButton.disabled) {
          submitButton.click();
        }
      }
    }
  });

  const cantidadInputs = document.querySelectorAll('input[name="cantidad"]');
  cantidadInputs.forEach((input) => {
    input.addEventListener("input", function () {
      let valor = parseInt(this.value);
      if (valor < 1) {
        this.value = "";
      } else if (valor > 999) {
        this.value = 999;
      }
    });
  });

  const modales = document.querySelectorAll(".modal");
  modales.forEach((modal) => {
    modal.addEventListener("shown.bs.modal", function () {
      const firstInput = this.querySelector(
        'input:not([readonly]):not([type="hidden"])'
      );
      if (firstInput) {
        firstInput.focus();
        firstInput.select();
      }
    });
  });
});
