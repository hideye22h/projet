document.addEventListener('DOMContentLoaded', function() {
    // --- Notification Badge Logic (Simulation) ---
    const notifBtn = document.getElementById('notifBtn');
    const notifDot = document.getElementById('notifDot');

    if (notifBtn && notifDot) {
        setTimeout(() => {
            const hasNewNotification = Math.random() > 0.3; 
            if (hasNewNotification) {
                notifDot.style.display = 'block';
                notifDot.animate([
                    { transform: 'scale(0)' },
                    { transform: 'scale(1.2)' },
                    { transform: 'scale(1)' }
                ], { duration: 300, easing: 'cubic-bezier(0.175, 0.885, 0.32, 1.275)' });
            }
        }, 1500);

        notifBtn.addEventListener('click', function() {
            if (notifDot.style.display === 'block') {
                notifDot.style.display = 'none';
            }
        });
    }

    // --- Sidebar Mobile Toggle ---
    const sidebar = document.getElementById('sidebarMenu');
    const toggleBtn = document.querySelector('[data-bs-toggle="offcanvas"]');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            sidebar.classList.toggle('show');
        });

        document.addEventListener('click', function(event) {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnToggle = toggleBtn.contains(event.target);

            if (!isClickInsideSidebar && !isClickOnToggle && window.innerWidth < 992 && sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
            }
        });
    }

    // --- Drag & Drop File Upload ---
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    const fileList = document.getElementById('fileList');

    if (dropZone && fileInput) {
        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });

        // Highlight drop zone when item is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        // Handle dropped files
        dropZone.addEventListener('drop', handleDrop, false);
        
        // Handle selected files via click
        fileInput.addEventListener('change', function() {
            handleFiles(this.files);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        function highlight(e) {
            dropZone.classList.add('dragover');
            dropZone.style.borderColor = 'var(--reclam-blue)';
            dropZone.style.backgroundColor = '#eff2ff';
        }

        function unhighlight(e) {
            dropZone.classList.remove('dragover');
            dropZone.style.borderColor = '#cbd5e1';
            dropZone.style.backgroundColor = '#f8f9ff';
        }

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files; // Update input files
            handleFiles(files);
        }

        function handleFiles(files) {
            fileList.innerHTML = '';
            if (files.length > 0) {
                // Change icon to checkmark
                const icon = dropZone.querySelector('.upload-icon i');
                if(icon) {
                    icon.className = 'fa-solid fa-check-circle text-success';
                }
                
                // List files
                [...files].forEach(file => {
                    const div = document.createElement('div');
                    div.className = 'd-flex align-items-center gap-2 mb-1 text-dark fw-medium';
                    div.innerHTML = `<i class="fa-regular fa-file text-primary"></i> ${file.name} <span class="text-muted small">(${formatBytes(file.size)})</span>`;
                    fileList.appendChild(div);
                });
            }
        }

        function formatBytes(bytes, decimals = 2) {
            if (!+bytes) return '0 Bytes';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return `${parseFloat((bytes / Math.pow(k, i)).toFixed(dm))} ${sizes[i]}`;
        }
    }
});
