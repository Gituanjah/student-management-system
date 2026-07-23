function showToast(message, type = 'success') {
    const toastContainer = document.createElement('div');
    toastContainer.className = `position-fixed bottom-0 end-0 p-3`;
    toastContainer.style.zIndex = '1055';
    
    toastContainer.innerHTML = `
        <div class="toast align-items-center text-white bg-${type} border-0 show" role="alert">
          <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
          </div>
        </div>
    `;
    document.body.appendChild(toastContainer);
    setTimeout(() => toastContainer.remove(), 3500);
}