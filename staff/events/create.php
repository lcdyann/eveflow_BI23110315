<?php
// Always include config first
require_once __DIR__ . '/../../config.php'; //global config

/* ---------- ACCESS CONTROL ---------- */
if (
    !isset($_SESSION['category'], $_SESSION['role']) ||
    $_SESSION['category'] !== 'staff' ||
    $_SESSION['role'] !== 'user'
) {
    http_response_code(403);
    exit('Access denied');
}

$user_id = $_SESSION['user_id'];


// Fetch categories for dropdown
$categories = [];
$sql = "SELECT category_id, categoryName FROM event_category ORDER BY categoryName ASC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>EveFlow Go - Create Event</title>
        <!-- Use BASE_PATH_CSS constant -->
         <link rel="stylesheet" href="<?=BASE_PATH_CSS ?>admin.css">
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    </head>
    <body>
        <!-- ======= Hero Section ======= -->
         <header class="hero">
            <div class="overlay"></div>
            <div class="hero-content">
                <h1>EveFlow Go - Staff Dashboard</h1>
            </div>
         </header>
         <div class="admin-container">
            <!-- Include sidebar -->
             <?php include(ROOT_PATH_STAFF . 'include/sidebar.php'); ?>

             <!-- Main Content -->
              <main class="section-content" id="section-content">
                <h2>Create Event</h2>
                <form action="create_action.php" method="POST" enctype="multipart/form-data">

                    <div>
                    <label for="event_name">Event Name</label>
                    <input type="text" id="event_name" name="event_name" value="" required />
                    </div>

                    <div>
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required></textarea>
                    </div>

                    <div>
                    <label for="organizer">Organizer</label>
                    <input type="text" name="organizer" value="">
                    </div>

                    <div>
                    <label for="contact_person">Contact Person</label>
                    <input type="text" name="contact_person" value="">
                    </div>

                    <div>
                    <label for="contact_no">Contact No</label>
                    <input type="text" name="contact_no" value="">
                    </div>

                    <div>
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat['category_id']) ?>">
                                <?= htmlspecialchars($cat['categoryName']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    </div>

                    <div>
                    <label for="venue">Venue</label>
                    <input type="text" id="venue" name="venue" value="" required />
                    </div>

                    <div>
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" value="" required />
                    </div>

                    <div>
                    <label for="time">Time</label>
                    <input type="time" name="time" value="" required>
                    </div>

                    <div>
                    <label for="mode">Mode</label>
                    <select id="mode" name="mode" required>
                        <?php
                        $modes = ['Physical', 'Online', 'Hybrid'];
                        foreach ($modes as $mode) {
                        $selected = ($event['mode'] === $mode) ? 'selected' : '';
                        echo "<option value='$mode' $selected>$mode</option>";
                        }
                        ?>
                    </select>
                    </div>

                    <div>
                    <label for="registration_close_date">Registration close date</label>
                    <input type="date" name="registration_close_date" value="">
                    </div>

                    <div>
                    <label for="max_participants">Max participants</label>
                    <input type="number" name="max_participants" value="">
                    </div>

                    <div>
                    <label for="fee">Fee</label>
                    <input type="number" step="0.01" name="fee" value="">
                    </div>

                    <div>
                    <label for="remarks">Remarks / Notes</label>
                    <textarea id="remarks" name="remarks"></textarea>
                    </div>

                    <div>
                    <label for="poster">Event Poster (Image)</label><br>
                    <input type="file" id="poster" name="poster" accept="image/*" />
                    </div>

                    <div>
                    <label for="visibility">Visibility</label>
                    <select id="visibility" name="visibility" required>
                        <option value="">-- Select Visibility --</option>
                        <option value="public">Public</option>
                        <option value="private">University Only</option>
                    </select>
                    </div>

                    <button type="submit">Create Event</button>
                </form>
                </main>

         </div>
          <!-- ======= Footer ======= -->
            <?php
                include(ROOT_PATH_STAFF . '/include/footer.php');
            ?> 

         <script>
            //Toggle submenu in sidebar visibility
            document.querySelectorAll('.submenu-toggle').forEach(btn => {
                btn.addEventListener('click', () => {
                    btn.nextElementSibling.classList.toggle('show');
                });
            });
         </script>
    </body>
</html>