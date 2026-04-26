<?php
require_once 'engine/JsonReader.php';
require_once 'engine/Config.php';
require_once 'engine/AdviceEngine.php';

try {
    $jsonReader = new JsonReader();
    $inputFormData = $jsonReader->load('input-form');
    $ecmData = $jsonReader->load('ecm');
    $speciesData = $jsonReader->load('species');
    $definitions = $jsonReader->load('definitions');
} catch (Exception $e) {
    die("Error loading configuration: " . $e->getMessage());
}

// Season Detection
function detectSeason($geo) {
    if ($geo !== 'EU') return 'spring';
    $dayOfYear = (int)date('z') + 1;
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

// 1. Process Advice
$engine = new AdviceEngine($ecmData, $speciesData, $definitions);
$currentAdvice = null;

if (!empty($_GET)) {
    $currentAdvice = $engine->generateAdvice($_GET);
}

// 2. Prepare Defaults for Load
if (empty($_GET)) {
    // Initial Load - Apply Proactive Seasonal Defaults
    $seasonalDefaults = $ecmData['seasonal_defaults'][$currentSeason] ?? [];
    foreach ($inputFormData['fields'] as &$field) {
        if ($field['name'] === 'season') {
            $field['default'] = $currentSeason;
        } elseif (isset($seasonalDefaults[$field['name']])) {
            $field['default'] = $seasonalDefaults[$field['name']];
        }
    }
} else {
    // Form Submitted - Preserve USER Input as the new defaults
    foreach ($inputFormData['fields'] as &$field) {
        if (isset($_GET[$field['name']])) {
            $field['default'] = $_GET[$field['name']];
        }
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
                        $checked = false;
                        if (is_array($field['default'])) {
                            $checked = in_array($option, $field['default']);
                        } else {
                            $checked = ($option === ($field['default'] ?? ''));
                        }
                        $checkedStr = $checked ? 'checked' : '';
                        ?>
                        <label class="checkbox-item">
                            <input type="checkbox" name="species[]" value="<?= $option ?>" <?= $checkedStr ?>>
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

        <?php if ($currentAdvice): ?>
        <section class="advice-section">
            <div class="advice-card">
                <h2>Fishing Strategy Suggestion</h2>
                
                <div class="advice-grid">
                    <div class="advice-item">
                        <span class="advice-label">Prey Concentration</span>
                        <span class="advice-value"><?= ucfirst($currentAdvice['prey_logic']['concentration']) ?></span>
                    </div>
                    <div class="advice-item">
                        <span class="advice-label">Vertical Zone</span>
                        <span class="advice-value"><?= ucfirst($currentAdvice['prey_logic']['vertical_zone']) ?></span>
                    </div>
                    <div class="advice-item">
                        <span class="advice-label">Horizontal Zone</span>
                        <span class="advice-value"><?= ucfirst($currentAdvice['prey_logic']['horizontal_zone']) ?></span>
                    </div>
                    <div class="advice-item">
                        <span class="advice-label">Confidence</span>
                        <span class="advice-value"><?= ($currentAdvice['prey_logic']['confidence'] * 100) ?>%</span>
                        <div class="confidence-bg">
                            <div class="confidence-fill" style="width: <?= ($currentAdvice['prey_logic']['confidence'] * 100) ?>%"></div>
                        </div>
                    </div>
                </div>

                <?php if (isset($currentAdvice['prey_logic']['note'])): ?>
                <p style="margin-top: 1.5rem; color: var(--text-dim); font-size: 0.875rem; font-style: italic;">
                    Note: <?= $currentAdvice['prey_logic']['note'] ?>
                </p>
                <?php endif; ?>

                <div style="margin-top: 1.5rem; border-top: 1px solid var(--border); padding-top: 1rem; font-size: 0.75rem; color: var(--text-dim);">
                    Generated at: <?= $currentAdvice['timestamp'] ?>
                </div>
            </div>
        </section>
        <?php endif; ?>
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