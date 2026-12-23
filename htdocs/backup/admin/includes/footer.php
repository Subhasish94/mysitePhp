

</div>


</main>

<footer class="footer mt-auto">
  &copy; 2025 Portfolio CMS. Developed with <span class="text-cyan">subhasish</span>.
</footer>
<button class="btn btn-sm " id="scrollToTopBtn">↑</button>

<script src="assets/js/script.js?nocache=<?php echo time(); ?>"></script>
</body>

</html>
<?php

$dir = 'C:\\xampp\\htdocs\\cms';
$pages = [];

// Scan all PHP files
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir)) as $file) {
    if (!$file->isDir() && strtolower(pathinfo($file->getFilename(), PATHINFO_EXTENSION)) === 'php') {
        $pages[] = pathinfo($file->getFilename(), PATHINFO_FILENAME);
    }
}

// Remove duplicates
$pages = array_unique($pages);

// Convert to JSON
$jsonData = json_encode($pages);

// Prepare data to update
$data = [
    'all_permissions' => $jsonData,
    // 'all_pages'       => $jsonData
];

// Update using your dbUpdate function
$updated = dbUpdate('admin', $data, "id = 1");

if ($updated) {
    echo "All pages and permissions saved successfully!";
} else {
    echo "No changes were made.";
}
