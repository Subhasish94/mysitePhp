document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const mainContainer = document.getElementById('main-container');
    const toggleButton = document.getElementById('sidebar-toggle');
    const isMobile = window.matchMedia('(max-width: 991.98px)').matches;

    // --- Sidebar Toggle Logic ---
    toggleButton.addEventListener('click', () => {
        if (isMobile) {
            // Mobile: Use 'open' class for visibility
            sidebar.classList.toggle('open');
        } else {
            // Desktop: Use 'collapsed' and 'shifted' classes for layout change
            sidebar.classList.toggle('collapsed');
            mainContainer.classList.toggle('shifted');
        }
    });

    // Close sidebar on body click in mobile view
    if (isMobile) {
        document.body.addEventListener('click', (e) => {
            // If the click is outside the sidebar and the toggle button
            if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && !toggleButton.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        });
    }


});

// Function to simulate a custom alert/modal (used in the HTML)
function showCustomAlert(title, message) {
    document.getElementById('customAlertTitle').textContent = title;
    document.getElementById('customAlertBody').textContent = message;

    // Use Bootstrap's Modal JS methods
    const customAlertModal = new bootstrap.Modal(document.getElementById('customAlertModal'));
    customAlertModal.show();
}

// scroll to top
// Get the button
const myButton = document.getElementById("scrollToTopBtn");

window.onscroll = function () {
    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        myButton.style.display = "block";
    } else {
        myButton.style.display = "none";
    }
};

myButton.onclick = function () {
    window.scrollTo({
        top: 0,
        behavior: 'smooth' // For smooth scrolling
    });
};

// ============ image preview =========
if ($('#userphoto').length > 0) {
    const fileInput = document.getElementById('userphoto');
    const preview = document.getElementById('preview');
    const errorMsg = document.getElementById('errorMsg');

    const MAX_SIZE_MB = 2; // Maximum file size in MB
    const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp']; // Allowed MIME types

    fileInput.addEventListener('change', function () {
        const file = this.files[0]; // single file only

        if (!file) {
            preview.style.display = 'none';
            errorMsg.textContent = '';
            return;
        }

        // Check file type
        if (!ALLOWED_TYPES.includes(file.type)) {
            errorMsg.textContent = "Invalid file type. Only JPG, PNG, GIF, WEBP allowed.";
            this.value = ''; // reset input
            preview.style.display = 'none';
            return;
        }

        // Check file size
        const sizeMB = file.size / (1024 * 1024);
        if (sizeMB > MAX_SIZE_MB) {
            errorMsg.textContent = `File is too large. Maximum size is ${MAX_SIZE_MB} MB.`;
            this.value = '';
            preview.style.display = 'none';
            return;
        }

        // // Show preview
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            errorMsg.textContent = '';
        }
        reader.readAsDataURL(file);
    });
}


$("#all").on("change", function () {
    $(".perm-checkbox").prop("checked", $(this).prop("checked"));
});

// Individual checkboxes
$(document).on("change", ".perm-checkbox", function () {
    $("#all").prop("checked", $(".perm-checkbox:checked").length === $(".perm-checkbox").length);
});



// ======== editor =========

function editor() {
    $('.editor').each(function () {
        if ($(this).next('.note-editor').length) {
            $(this).summernote('destroy');
        }
    });
    $('.editor').summernote({
        placeholder: 'Type your content here...',
        disableDragAndDrop: false,
        // shortcuts: true,
        tabsize: 2,
        height: 300,
        codemirror: {
            theme: 'monokai',
            lineNumbers: true
        },
        toolbar: [
            ['style', ['codeview', 'style', 'ul', 'ol', 'table', 'paragraph', 'color', 'clear']],
            ['para', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript']],
            // ['view', ['codeview' , 'table']],    
            // ['font', ['strikethrough', 'superscript', 'subscript']],
            // ['insert', ['link', 'picture', 'video']],
            // ['view', ['codeview', 'fullscreen', 'help']]
            ['fontname', ['fontname', 'fullscreen']],
        ],
        styleTags: [
            'p',
            { title: 'h1', tag: 'p', value: 'h1' },
            { title: 'h2', tag: 'p', value: 'h2' },
            { title: 'h3', tag: 'p', value: 'h3' },
            { title: 'h4', tag: 'p', value: 'h4' },
            { title: 'h5', tag: 'p', value: 'h5' },
            { title: 'h6', tag: 'p', value: 'h6' },
            { title: 'Code', tag: 'code', value: 'code' },
            { title: 'Quote', tag: 'blockquote', value: 'blockquote' },
            { title: 'Preformatted', tag: 'pre', value: 'pre' },
            { title: 'Marked', tag: 'mark', value: 'mark' },
            { title: 'Deleted', tag: 'del', value: 'del' },
            { title: 'Small', tag: 'small', value: 'small' },
            { title: 'Strong', tag: 'strong', value: 'strong' },
        ],
        colors: [
            ['#000000', '#444444', '#666666', '#999999', '#cccccc', '#ffffff'],
            ['#ff0000', '#ff9900', '#ffff00', '#00ff00', '#00ffff', '#0000ff', '#9900ff', '#ff00ff'],
            ['#f4cccc', '#fce5cd', '#fff2cc', '#d9ead3', '#d0e0e3', '#cfe2f3', '#d9d2e9', '#ead1dc'],
            ['#ea9999', '#f9cb9c', '#ffe599', '#b6d7a8', '#a2c4c9', '#9fc5e8', '#b4a7d6', '#d5a6bd'],
            ['#e06666', '#f6b26b', '#ffd966', '#93c47d', '#76a5af', '#6fa8dc', '#8e7cc3', '#c27ba0'],
            // Add your own row:
            ['#123456', '#654321', '#ff4444', '#44ff44', '#4444ff']
        ]

    });

}
$(document).ready(function () {
    editor();
});