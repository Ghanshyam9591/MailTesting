<?php
/**
 * Log Viewer
 * 
 * View email logs in a web interface
 */

require_once 'send_mail.php';

// Security: Add authentication here if needed
// For production, add proper authentication
$allowed = true; // Set to false and add your auth logic

if (!$allowed) {
    die("Access denied");
}

$date = $_GET['date'] ?? date('Y-m-d');
$lines = isset($_GET['lines']) ? (int)$_GET['lines'] : 100;

// Get log entries
$logEntries = readLogs($date, $lines);

// Get available log files
$logFiles = [];
if (is_dir(LOG_DIR)) {
    $files = scandir(LOG_DIR);
    foreach ($files as $file) {
        if (preg_match('/^mail_(\d{4}-\d{2}-\d{2})\.log$/', $file, $matches)) {
            $logFiles[] = $matches[1];
        }
    }
    rsort($logFiles); // Most recent first
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Logs Viewer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        
        .controls {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }
        
        .control-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        label {
            font-size: 12px;
            color: #666;
            font-weight: 600;
        }
        
        input, select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        button {
            padding: 8px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 20px;
        }
        
        button:hover {
            background: #5568d3;
        }
        
        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .stat-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 5px;
            min-width: 150px;
        }
        
        .stat-box.error {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .stat-box.success {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .stat-label {
            font-size: 12px;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: bold;
        }
        
        .log-container {
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 20px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            max-height: 600px;
            overflow-y: auto;
            line-height: 1.6;
        }
        
        .log-entry {
            margin-bottom: 8px;
            padding: 5px;
            border-left: 3px solid transparent;
        }
        
        .log-entry:hover {
            background: #2d2d2d;
        }
        
        .log-entry.INFO {
            border-left-color: #4facfe;
        }
        
        .log-entry.ERROR {
            border-left-color: #f5576c;
            color: #ff6b6b;
        }
        
        .log-entry.DEBUG {
            border-left-color: #888;
            opacity: 0.7;
        }
        
        .timestamp {
            color: #858585;
        }
        
        .level {
            font-weight: bold;
            margin: 0 10px;
        }
        
        .no-logs {
            text-align: center;
            padding: 40px;
            color: #888;
        }
        
        .refresh-btn {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📧 Email Logs Viewer</h1>
        
        <div class="controls">
            <div class="control-group">
                <label>Select Date</label>
                <select name="date" id="dateSelect" onchange="updateLogs()">
                    <?php foreach ($logFiles as $logDate): ?>
                        <option value="<?php echo $logDate; ?>" <?php echo $logDate === $date ? 'selected' : ''; ?>>
                            <?php echo date('M d, Y', strtotime($logDate)); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="control-group">
                <label>Number of Lines</label>
                <select name="lines" id="linesSelect" onchange="updateLogs()">
                    <option value="50" <?php echo $lines === 50 ? 'selected' : ''; ?>>50</option>
                    <option value="100" <?php echo $lines === 100 ? 'selected' : ''; ?>>100</option>
                    <option value="200" <?php echo $lines === 200 ? 'selected' : ''; ?>>200</option>
                    <option value="500" <?php echo $lines === 500 ? 'selected' : ''; ?>>500</option>
                    <option value="1000" <?php echo $lines === 1000 ? 'selected' : ''; ?>>1000</option>
                </select>
            </div>
            
            <button class="refresh-btn" onclick="location.reload()">🔄 Refresh</button>
        </div>
        
        <?php
        // Calculate statistics
        $totalEntries = count($logEntries);
        $infoCount = 0;
        $errorCount = 0;
        
        foreach ($logEntries as $entry) {
            if (strpos($entry, '[INFO]') !== false) $infoCount++;
            if (strpos($entry, '[ERROR]') !== false) $errorCount++;
        }
        ?>
        
        <div class="stats">
            <div class="stat-box">
                <div class="stat-label">Total Entries</div>
                <div class="stat-value"><?php echo $totalEntries; ?></div>
            </div>
            <div class="stat-box success">
                <div class="stat-label">Info Logs</div>
                <div class="stat-value"><?php echo $infoCount; ?></div>
            </div>
            <div class="stat-box error">
                <div class="stat-label">Errors</div>
                <div class="stat-value"><?php echo $errorCount; ?></div>
            </div>
        </div>
        
        <div class="log-container">
            <?php if (empty($logEntries)): ?>
                <div class="no-logs">
                    <p>No log entries found for <?php echo date('M d, Y', strtotime($date)); ?></p>
                    <p style="margin-top: 10px; font-size: 12px;">Logs are stored in: <?php echo LOG_DIR; ?></p>
                </div>
            <?php else: ?>
                <?php foreach ($logEntries as $entry): ?>
                    <?php
                    $class = 'log-entry';
                    if (strpos($entry, '[ERROR]') !== false) {
                        $class .= ' ERROR';
                    } elseif (strpos($entry, '[INFO]') !== false) {
                        $class .= ' INFO';
                    } elseif (strpos($entry, '[DEBUG]') !== false) {
                        $class .= ' DEBUG';
                    }
                    ?>
                    <div class="<?php echo $class; ?>">
                        <?php echo htmlspecialchars($entry); ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function updateLogs() {
            const date = document.getElementById('dateSelect').value;
            const lines = document.getElementById('linesSelect').value;
            window.location.href = '?date=' + date + '&lines=' + lines;
        }
        
        // Auto-refresh every 30 seconds
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>

