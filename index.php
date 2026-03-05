<?php
require_once 'engine/JsonReader.php';
require_once 'engine/Config.php';

try {
    $jsonReader = new JsonReader();
    $inputFormData = $jsonReader->load('input-form');
    $ecmData = $jsonReader->load('ecm');
} catch (Exception $e) {
    die("Error loading configuration: " . $e->getMessage());
}

// Season Detection using Config
function detectSeason($geo) {
    if ($geo !== 'EU') return 'spring';

    $dayOfYear = (int)date('z') + 1; // 1 to 365/366
    $thresholds = Config::CALENDAR_THRESHOLDS;

    if ($dayOfYear < $thresholds['early_spring']) return 'winter';
    if ($dayOfYear < $thresholds['spring'])       return 'early_spring';
    if ($dayOfYear < $thresholds['summer'])       return 'spring';
    if ($dayOfYear < $thresholds['top_summer'])   return 'summer';
    if ($dayOfYear < $thresholds['autumn'])       return 'top_summer';
    if ($dayOfYear < $thresholds['late_autumn'])  return 'autumn';
    if ($dayOfYear < $thresholds['early_winter']) return 'late_autumn';
    return 'early_winter';
}

$currentSeason = detectSeason(Config::GEO);
$seasonalDefaults = $ecmData['seasonal_defaults'][$currentSeason] ?? [];

// Apply seasonal defaults to input-form data for initial PHP load
foreach ($inputFormData['fields'] as &$field) {
    if ($field['name'] === 'season') {
        $field['default'] = $currentSeason;
    } elseif (isset($seasonalDefaults[$field['name']])) {
        $field['default'] = $seasonalDefaults[$field['name']];
    }
}
unset($field);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fishing Advice Engine</title>
    <link rel="stylesheet" href="assets/css/main.css?v=<?php echo filemtime('assets/css/main.css'); ?>">
</head>
<body>
    <pre>
<?php
// print_r($inputFormData);
?>
    </pre>
    <div class="container">
        <h1>Fishing Advice Engine</h1>

        <form action="" method="GET">
            <div>
                <label>Species:</label>
                <div class="checkbox-grid">
                    <?php
                    $field = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'species'))[0];
                    foreach ($field['options'] as $option):
                        $checked = ($option === ($field['default'] ?? '')) ? 'checked' : '';
                        ?>
                        <label class="checkbox-item">
                            <input type="checkbox" name="species[]" value="<?= $option ?>" <?= $checked ?>>
                            <span><?= ucfirst(str_replace('_', ' ', $option)) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <label for="season">Season:</label>
                <select name="season" id="season">
                    <?php
                    $field = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'season'))[0];
                    foreach ($field['options'] as $option):
                        $selected = ($option === ($field['default'] ?? '')) ? 'selected' : '';
                        echo "                    <option value=\"$option\" $selected>" . ucfirst(str_replace('_', ' ', $option)) . "</option>\n";
                    endforeach;
                    ?>
                </select>
            </div>

            <div>
                <label for="water_temp_c">Water Temp (°C):</label>
                <?php $field = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'water_temp_c'))[0]; ?>
                <input type="number" name="water_temp_c" id="water_temp_c" min="<?= $field['min'] ?>" max="<?= $field['max'] ?>" value="<?= $field['default'] ?>">
            </div>

            <div>
                <label for="water_level">Water Level:</label>
                <select name="water_level" id="water_level">
                    <?php
                    $field = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'water_level'))[0];
                    foreach ($field['options'] as $option):
                        $selected = ($option === ($field['default'] ?? '')) ? 'selected' : '';
                        echo "                    <option value=\"$option\" $selected>" . ucfirst(str_replace('_', ' ', $option)) . "</option>\n";
                    endforeach;
                    ?>
                </select>
            </div>

            <div>
                <label for="water_clarity">Water Clarity:</label>
                <select name="water_clarity" id="water_clarity">
                    <?php
                    $field = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'water_clarity'))[0];
                    foreach ($field['options'] as $option):
                        $selected = ($option === ($field['default'] ?? '')) ? 'selected' : '';
                        echo "                    <option value=\"$option\" $selected>" . ucfirst(str_replace('_', ' ', $option)) . "</option>\n";
                    endforeach;
                    ?>
                </select>
            </div>

            <div>
                <label for="light_level">Light Level:</label>
                <select name="light_level" id="light_level">
                    <?php
                    $field = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'light_level'))[0];
                    foreach ($field['options'] as $option):
                        $selected = ($option === ($field['default'] ?? '')) ? 'selected' : '';
                        echo "                    <option value=\"$option\" $selected>" . ucfirst(str_replace('_', ' ', $option)) . "</option>\n";
                    endforeach;
                    ?>
                </select>
            </div>

            <div>
                <label for="wind_strength">Wind Strength:</label>
                <select name="wind_strength" id="wind_strength">
                    <?php
                    $field = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'wind_strength'))[0];
                    foreach ($field['options'] as $option):
                        $selected = ($option === ($field['default'] ?? '')) ? 'selected' : '';
                        echo "                    <option value=\"$option\" $selected>" . ucfirst(str_replace('_', ' ', $option)) . "</option>\n";
                    endforeach;
                    ?>
                </select>
            </div>

            <div>
                <label for="current_strength">Current Strength:</label>
                <select name="current_strength" id="current_strength">
                    <?php
                    $field = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'current_strength'))[0];
                    foreach ($field['options'] as $option):
                        $selected = ($option === ($field['default'] ?? '')) ? 'selected' : '';
                        echo "                    <option value=\"$option\" $selected>" . ucfirst(str_replace('_', ' ', $option)) . "</option>\n";
                    endforeach;
                    ?>
                </select>
            </div>

            <div>
                <label for="sun_angle">Sun Angle (0-1):</label>
                <?php $field = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'sun_angle'))[0]; ?>
                <input type="number" name="sun_angle" id="sun_angle" step="<?= $field['step'] ?? '0.1' ?>" min="<?= $field['min'] ?>" max="<?= $field['max'] ?>" value="<?= $field['default'] ?>">
            </div>

            <div>
                <label for="cloud_cover">Cloud Cover (%):</label>
                <?php $field = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'cloud_cover'))[0]; ?>
                <input type="number" name="cloud_cover" id="cloud_cover" min="<?= $field['min'] ?>" max="<?= $field['max'] ?>" value="<?= $field['default'] ?>">
            </div>

            <div>
                <label for="pressure_trend">Pressure Trend:</label>
                <select name="pressure_trend" id="pressure_trend">
                    <?php
                    $field = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'pressure_trend'))[0];
                    foreach ($field['options'] as $option):
                        $selected = ($option === ($field['default'] ?? '')) ? 'selected' : '';
                        echo "                    <option value=\"$option\" $selected>" . ucfirst(str_replace('_', ' ', $option)) . "</option>\n";
                    endforeach;
                    ?>
                </select>
            </div>

            <div>
                <label for="forage_activity">Forage Activity (0-5):</label>
                <?php $field = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'forage_activity'))[0]; ?>
                <input type="number" name="forage_activity" id="forage_activity" min="<?= $field['min'] ?>" max="<?= $field['max'] ?>" value="<?= $field['default'] ?>">
            </div>

            <fieldset>
                <legend>Prey Signal</legend>
                <div>
                    <label for="prey_concentration">Concentration:</label>
                    <select name="prey_concentration" id="prey_concentration">
                        <?php
                        $preySignal = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'prey_signal'))[0];
                        $field = array_values(array_filter($preySignal['fields'], fn($f) => $f['name'] === 'concentration'))[0];
                        foreach ($field['options'] as $option):
                            $selected = ($option === ($field['default'] ?? '')) ? 'selected' : '';
                            echo "                        <option value=\"$option\" $selected>" . ucfirst(str_replace('_', ' ', $option)) . "</option>\n";
                        endforeach;
                        ?>
                    </select>
                </div>
                <div>
                    <label for="prey_vertical_zone">Vertical Zone:</label>
                    <select name="prey_vertical_zone" id="prey_vertical_zone">
                        <?php
                        $preySignal = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'prey_signal'))[0];
                        $field = array_values(array_filter($preySignal['fields'], fn($f) => $f['name'] === 'vertical_zone'))[0];
                        foreach ($field['options'] as $option):
                            $selected = ($option === ($field['default'] ?? '')) ? 'selected' : '';
                            echo "                        <option value=\"$option\" $selected>" . ucfirst(str_replace('_', ' ', $option)) . "</option>\n";
                        endforeach;
                        ?>
                    </select>
                </div>
                <div>
                    <label for="prey_horizontal_zone">Horizontal Zone:</label>
                    <select name="prey_horizontal_zone" id="prey_horizontal_zone">
                        <?php
                        $preySignal = array_values(array_filter($inputFormData['fields'], fn($f) => $f['name'] === 'prey_signal'))[0];
                        $field = array_values(array_filter($preySignal['fields'], fn($f) => $f['name'] === 'horizontal_zone'))[0];
                        foreach ($field['options'] as $option):
                            $selected = ($option === ($field['default'] ?? '')) ? 'selected' : '';
                            echo "                        <option value=\"$option\" $selected>" . ucfirst(str_replace('_', ' ', $option)) . "</option>\n";
                        endforeach;
                        ?>
                    </select>
                </div>
            </fieldset>

            <br>
            <button type="submit">Submit</button>
        </form>
    </div>

    <script>
    const seasonalDefaults = <?= json_encode($ecmData['seasonal_defaults']) ?>;

    document.getElementById('season').addEventListener('change', function() {
        const selectedSeason = this.value;
        const defaults = seasonalDefaults[selectedSeason];
        
        if (defaults) {
            Object.entries(defaults).forEach(([fieldId, value]) => {
                const element = document.getElementById(fieldId);
                if (element) {
                    element.value = value;
                    // Trigger flash effect to show user it changed
                    element.style.transition = 'none';
                    element.style.backgroundColor = 'rgba(56, 189, 248, 0.2)';
                    setTimeout(() => {
                        element.style.transition = 'background-color 0.5s ease';
                        element.style.backgroundColor = '';
                    }, 50);
                }
            });
        }
    });
    </script>
</body>