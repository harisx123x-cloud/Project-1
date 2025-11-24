<?php
// Simple verification script
echo "=== ASSIGNMENT ATTACHMENT FIX VERIFICATION ===\n\n";

// Check 1: Admin view uses route() calls
echo "1. Checking admin view for route() calls...\n";
$adminView = file_get_contents(__DIR__ . '/resources/views/admin/assignments.blade.php');
$hasMediaView = strpos($adminView, "route('media.view'") !== false;
$hasMediaDownload = strpos($adminView, "route('media.download'") !== false;
echo "   - route('media.view') found: " . ($hasMediaView ? "✓ YES" : "✗ NO") . "\n";
echo "   - route('media.download') found: " . ($hasMediaDownload ? "✓ YES" : "✗ NO") . "\n";

// Check 2: Student view uses route() calls
echo "\n2. Checking student view for route() calls...\n";
$studentView = file_get_contents(__DIR__ . '/resources/views/student/assignment.blade.php');
$hasMediaViewStudent = strpos($studentView, "route('media.view'") !== false;
$hasMediaDownloadStudent = strpos($studentView, "route('media.download'") !== false;
echo "   - route('media.view') found: " . ($hasMediaViewStudent ? "✓ YES" : "✗ NO") . "\n";
echo "   - route('media.download') found: " . ($hasMediaDownloadStudent ? "✓ YES" : "✗ NO") . "\n";

// Check 3: Controller methods exist
echo "\n3. Checking AdminAssignmentController methods...\n";
$controller = file_get_contents(__DIR__ . '/app/Http/Controllers/AdminAssignmentController.php');
$hasViewMedia = strpos($controller, "public function viewMedia") !== false;
$hasDownloadMedia = strpos($controller, "public function downloadMedia") !== false;
echo "   - viewMedia() method found: " . ($hasViewMedia ? "✓ YES" : "✗ NO") . "\n";
echo "   - downloadMedia() method found: " . ($hasDownloadMedia ? "✓ YES" : "✗ NO") . "\n";

// Check 4: Routes defined
echo "\n4. Checking routes/web.php for media routes...\n";
$routes = file_get_contents(__DIR__ . '/routes/web.php');
$hasMediaViewRoute = strpos($routes, "name('media.view'") !== false;
$hasMediaDownloadRoute = strpos($routes, "name('media.download'") !== false;
echo "   - media.view route defined: " . ($hasMediaViewRoute ? "✓ YES" : "✗ NO") . "\n";
echo "   - media.download route defined: " . ($hasMediaDownloadRoute ? "✓ YES" : "✗ NO") . "\n";

echo "\n=== SUMMARY ===\n";
$allOk = $hasMediaView && $hasMediaDownload && $hasMediaViewStudent && $hasMediaDownloadStudent && $hasViewMedia && $hasDownloadMedia && $hasMediaViewRoute && $hasMediaDownloadRoute;
echo "All components in place: " . ($allOk ? "✓ YES - Ready to test!" : "✗ NO - Some issues found") . "\n";
?>
