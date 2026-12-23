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


/* --- Updated JavaScript Logic (12-Hour AM/PM) --- */
function updateClock() {
    const now = new Date();

    // Get 24-hour time
    let hours = now.getHours();
    const minutes = now.getMinutes().toString().padStart(2, '0');
    const seconds = now.getSeconds().toString().padStart(2, '0');

    // Determine AM or PM
    const ampm = hours >= 12 ? 'PM' : 'AM';

    // Convert to 12-hour format: 0 becomes 12, 13 becomes 1, etc.
    hours = hours % 12;
    hours = hours ? hours : 12; // The hour '0' should be '12'

    // Pad the 12-hour display hour with a leading zero if needed (e.g., 09)
    const displayHours = hours.toString().padStart(2, '0');

    // Define the animated colon HTML element
    const animatedColon = '<span class="colon">:</span>';
    const ampmIndicator = `<span class="ampm-indicator">${ampm}</span>`;

    // Construct the time string with the animated colons and AM/PM indicator
    const timeString =
        `${displayHours}${animatedColon}${minutes}${animatedColon}${seconds}${ampmIndicator}`;

    // Update the clock element's inner HTML
    document.getElementById('live-clock').innerHTML = timeString;
}

// 1. Run the function immediately
updateClock();

// 2. Set interval to run the function every 1 second (1000ms)
setInterval(updateClock, 1000);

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



// =======================add page edit page ==================
$(document).ready(function () {

    const dropdown = new bootstrap.Dropdown($('#dropdownInput')[0], {
        autoClose: true
    });

    // Dropdown autocomplete
    function updateDropdown() {
        const val = $("#dropdownInput").val().toLowerCase();
        const filtered = allSlugs.filter(item => item.toLowerCase().includes(val));

        const listItems = filtered.map(item => `<li class="px-2">${item}</li>`).join('');
        $("#dropdownList").html(listItems);

        filtered.length ? dropdown.show() : dropdown.hide();
    }

    $("#dropdownInput").on("focus input", updateDropdown);

    $(document).on("click", "#dropdownList li", function () {
        dropdown.hide();
    });

    $(document).click(function (event) {
        if (!$(event.target).closest(".dropdown").length) dropdown.hide();
    });

    // Form validation
    function validateForm(formSelector) {
        let isValid = true;
        $(formSelector).find('.validate').each(function () {
            const value = $(this).val().trim();
            const errorMsg = $(this).data('error');

            if (!value) {
                isValid = false;
                $(this).addClass('is-invalid');
                if (!$(this).next('.invalid-feedback').length) {
                    $(this).after(`<div class="invalid-feedback">${errorMsg}</div>`);
                }
            } else {
                $(this).removeClass('is-invalid');
                $(this).next('.invalid-feedback').remove();
            }
        });
        return isValid;
    }

    $('#pageForm').on('submit', function (e) {
        if (!validateForm(this)) e.preventDefault();
    });
    $('#dropdownInput').on('keyup change', function () {
        let rawVal = $(this).val().toLowerCase().trim();

        // Exact match check
        if (rawVal === 'home' || rawVal === 'index') {
            $('#slug').val('/');
        } else {
            let slug = rawVal
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            $('#slug').val(slug);
        }
    });
});
$(document).ready(function () {
    // Toggle the list visibility
    $('.show_section').click(function (e) {
        // Prevent toggle if clicking inside the list
        if (!$(e.target).closest('.section-list').length) {
            $(".section-list").slideToggle(200);
        }
    });

    // When a radio button is clicked
    $('input[name="section_type"]').change(function () {
        var label = $(this).next('label').text();
        $('#selected-label').text(label); // Update the display text
        $(".section-list").slideUp(200); // Close the menu
    });
});

$(document).ready(function () {
    setTimeout(function () {
        $(".alert").fadeOut(500, function () {
            $(this).remove();
        });
    }, 2000);
});