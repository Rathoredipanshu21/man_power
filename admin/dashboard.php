<?php
session_start();
include '../config/db.php'; // Ensure this path is correct

// --- Helper function to prevent errors if a query fails ---
function get_count($conn, $table) {
    if (!$conn || $conn->connect_error) return 0;
    $result = $conn->query("SELECT COUNT(id) as count FROM `$table`");
    if ($result) {
        return $result->fetch_assoc()['count'] ?? 0;
    }
    return 0;
}

// --- 1. FETCH DATA FOR STAT CARDS ---
$total_contacts = get_count($conn, 'contacts');
$total_banners = get_count($conn, 'hero_images');
$total_services = get_count($conn, 'services');
$total_sub_services = get_count($conn, 'sub_services');
$total_testimonials = get_count($conn, 'testimonials');

// --- 2. FETCH DATA FOR BAR CHART (Activity in Last 7 Days) ---
$chart_labels = [];
$contact_data = [];
$service_data = [];
$testimonial_data = [];

for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[] = date('D, M j', strtotime($date));
    
    if ($conn && !$conn->connect_error) {
        $contact_result = $conn->query("SELECT COUNT(id) as count FROM contacts WHERE DATE(created_at) = '$date'");
        $contact_data[] = $contact_result ? $contact_result->fetch_assoc()['count'] : 0;
        
        $service_result = $conn->query("SELECT COUNT(id) as count FROM services WHERE DATE(created_at) = '$date'");
        $service_data[] = $service_result ? $service_result->fetch_assoc()['count'] : 0;

        $testimonial_result = $conn->query("SELECT COUNT(id) as count FROM testimonials WHERE DATE(created_at) = '$date'");
        $testimonial_data[] = $testimonial_result ? $testimonial_result->fetch_assoc()['count'] : 0;
    } else {
        // Use dummy data if no DB connection
        $contact_data[] = 0;
        $service_data[] = 0;
        $testimonial_data[] = 0;
    }
}


// --- 3. FETCH DATA FOR DOUGHNUT CHART (Content Breakdown) ---
$content_breakdown_data = [
    'labels' => ['Banners', 'Services', 'Sub-Services', 'Testimonials'],
    'data' => [$total_banners, $total_services, $total_sub_services, $total_testimonials]
];

// --- 4. FETCH DATA FOR RECENT ACTIVITY TABLE ---
$recent_contacts_query = "SELECT name, email, created_at FROM contacts ORDER BY created_at DESC LIMIT 5";
$recent_contacts_result = ($conn && !$conn->connect_error) ? $conn->query($recent_contacts_query) : false;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --bg-main: #f4f7fe;
            --bg-card: #ffffff;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --border-color: #e2e8f0;
            --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.07), 0 4px 6px -4px rgba(0, 0, 0, 0.07);
            --radius: 1rem;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-dark);
            padding: 2rem;
        }
        .main-grid {
            display: grid;
            gap: 2rem;
        }
        /* Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
        }
        .stat-card {
            background-color: var(--bg-card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-8px);
        }
        .stat-card .icon {
            font-size: 2rem;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: #fff;
            flex-shrink: 0;
        }
        .stat-card .details .number {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1;
        }
        .stat-card .details .label {
            font-size: 1rem;
            color: var(--text-light);
        }
        /* Chart & Table Cards */
        .content-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            lg:grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }
        .content-card {
            background-color: var(--bg-card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 1.5rem;
        }
        .content-card h2 {
            margin: 0 0 1.5rem 0;
            font-size: 1.25rem;
            font-weight: 600;
        }
        .lg-col-span-2 {
            grid-column: span 2 / span 2;
        }
        /* Recent Activity Table */
        .activity-table {
            width: 100%;
            border-collapse: collapse;
        }
        .activity-table td, .activity-table th {
            padding: 0.75rem 0;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        .activity-table tr:last-child td { border-bottom: none; }
        .activity-table .email { color: var(--text-light); font-size: 0.9em; }
        .activity-table .time { color: #9ca3af; font-size: 0.8em; text-align: right; }
    </style>
</head>
<body>
    <div class="main-grid">
        <div class="stats-grid">
            <div class="stat-card" data-aos="fade-up">
                <div class="icon" style="background: linear-gradient(45deg, #3b82f6, #60a5fa);"><i class="fas fa-envelope-open-text"></i></div>
                <div class="details"><div class="number"><?php echo $total_contacts; ?></div><div class="label">Total Contacts</div></div>
            </div>
            <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                <div class="icon" style="background: linear-gradient(45deg, #10b981, #34d399);"><i class="fas fa-images"></i></div>
                <div class="details"><div class="number"><?php echo $total_banners; ?></div><div class="label">Hero Banners</div></div>
            </div>
            <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                <div class="icon" style="background: linear-gradient(45deg, #8b5cf6, #a78bfa);"><i class="fas fa-briefcase"></i></div>
                <div class="details"><div class="number"><?php echo $total_services; ?></div><div class="label">Main Services</div></div>
            </div>
            <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                <div class="icon" style="background: linear-gradient(45deg, #f97316, #fb923c);"><i class="fas fa-cogs"></i></div>
                <div class="details"><div class="number"><?php echo $total_sub_services; ?></div><div class="label">Sub Services</div></div>
            </div>
            <div class="stat-card" data-aos="fade-up" data-aos-delay="400">
                <div class="icon" style="background: linear-gradient(45deg, #ec4899, #f472b6);"><i class="fas fa-comment-dots"></i></div>
                <div class="details"><div class="number"><?php echo $total_testimonials; ?></div><div class="label">Testimonials</div></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 flex flex-col gap-6">
                <div class="content-card" data-aos="fade-up">
                    <h2>Weekly Activity</h2>
                    <div style="height: 300px;"><canvas id="activityChart"></canvas></div>
                </div>
                <div class="content-card" data-aos="fade-up">
                    <h2><i class="fas fa-history mr-2"></i>Recent Contacts</h2>
                    <table class="activity-table">
                        <tbody>
                            <?php if ($recent_contacts_result && $recent_contacts_result->num_rows > 0): ?>
                                <?php while($row = $recent_contacts_result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div><strong><?php echo htmlspecialchars($row['name']); ?></strong></div>
                                        <div class="email"><?php echo htmlspecialchars($row['email']); ?></div>
                                    </td>
                                    <td class="time"><?php echo date('M j, g:i A', strtotime($row['created_at'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="2" class="text-center py-4">No recent contacts found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="content-card" data-aos="fade-up">
                <h2>Content Breakdown</h2>
                <div style="height: 300px; margin-top: 2rem;"><canvas id="contentChart"></canvas></div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
        
        Chart.defaults.font.family = "'Poppins', sans-serif";
        Chart.defaults.responsive = true;
        Chart.defaults.maintainAspectRatio = false;

        // 1. Bar Chart: Weekly Activity
        const activityCtx = document.getElementById('activityChart').getContext('2d');
        new Chart(activityCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [
                    { label: 'Contacts', data: <?php echo json_encode($contact_data); ?>, backgroundColor: '#3b82f6' },
                    { label: 'Services', data: <?php echo json_encode($service_data); ?>, backgroundColor: '#8b5cf6' },
                    { label: 'Testimonials', data: <?php echo json_encode($testimonial_data); ?>, backgroundColor: '#ec4899' }
                ]
            },
            options: {
                plugins: { legend: { position: 'top' } },
                scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, beginAtZero: true } },
                borderWidth: 1,
                borderRadius: 4
            }
        });

        // 2. Doughnut Chart: Content Breakdown
        const contentCtx = document.getElementById('contentChart').getContext('2d');
        new Chart(contentCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($content_breakdown_data['labels']); ?>,
                datasets: [{
                    data: <?php echo json_encode($content_breakdown_data['data']); ?>,
                    backgroundColor: ['#10b981', '#8b5cf6', '#f97316', '#ec4899'],
                    borderColor: 'var(--bg-card)',
                    borderWidth: 5,
                    hoverOffset: 15
                }]
            },
            options: {
                cutout: '70%',
                plugins: { legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true } } }
            }
        });
    </script>
</body>
</html>
<?php if ($conn && !$conn->connect_error) $conn->close(); ?>