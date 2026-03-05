<?php
require_once 'engine/JsonReader.php';

try {
    $jsonReader = new JsonReader();
    $inputFormData = $jsonReader->load('input-form');
} catch (Exception $e) {
    die("Error loading configuration: " . $e->getMessage());
}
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
print_r($inputFormData);
?>
    </pre>
    <div class="container">
        <h1>Fishing Advice Engine</h1>

        <form action="" method="GET">
            <div>
                <label for="species">Species:</label>
                <select name="species" id="species">
                    <option value="zander" selected>Zander</option>
                    <option value="pike">Pike</option>
                    <option value="asp">Asp</option>
                    <option value="perch">Perch</option>
                    <option value="barbel">Barbel</option>
                    <option value="catfish">Catfish</option>
                </select>
            </div>

            <div>
                <label for="season">Season:</label>
                <select name="season" id="season">
                    <option value="winter">Winter</option>
                    <option value="early_spring">Early Spring</option>
                    <option value="spring" selected>Spring</option>
                    <option value="summer">Summer</option>
                    <option value="autumn">Autumn</option>
                </select>
            </div>

            <div>
                <label for="water_temp_c">Water Temp (°C):</label>
                <input type="number" name="water_temp_c" id="water_temp_c" min="0" max="30" value="15">
            </div>

            <div>
                <label for="water_level">Water Level:</label>
                <select name="water_level" id="water_level">
                    <option value="low">Low</option>
                    <option value="normal" selected>Normal</option>
                    <option value="high">High</option>
                </select>
            </div>

            <div>
                <label for="water_clarity">Water Clarity:</label>
                <select name="water_clarity" id="water_clarity">
                    <option value="clear" selected>Clear</option>
                    <option value="slightly_stained">Slightly Stained</option>
                    <option value="muddy">Muddy</option>
                </select>
            </div>

            <div>
                <label for="light_level">Light Level:</label>
                <select name="light_level" id="light_level">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                </select>
            </div>

            <div>
                <label for="wind_strength">Wind Strength:</label>
                <select name="wind_strength" id="wind_strength">
                    <option value="calm" selected>Calm</option>
                    <option value="moderate">Moderate</option>
                    <option value="strong">Strong</option>
                </select>
            </div>

            <div>
                <label for="current_strength">Current Strength:</label>
                <select name="current_strength" id="current_strength">
                    <option value="none">None</option>
                    <option value="slow" selected>Slow</option>
                    <option value="moderate">Moderate</option>
                    <option value="strong">Strong</option>
                </select>
            </div>

            <div>
                <label for="sun_angle">Sun Angle (0-1):</label>
                <input type="number" name="sun_angle" id="sun_angle" step="0.1" min="0" max="1" value="0.5">
            </div>

            <div>
                <label for="cloud_cover">Cloud Cover (%):</label>
                <input type="number" name="cloud_cover" id="cloud_cover" min="0" max="100" value="30">
            </div>

            <div>
                <label for="pressure_trend">Pressure Trend:</label>
                <select name="pressure_trend" id="pressure_trend">
                    <option value="rising">Rising</option>
                    <option value="steady" selected>Steady</option>
                    <option value="falling">Falling</option>
                </select>
            </div>

            <div>
                <label for="forage_activity">Forage Activity (0-5):</label>
                <input type="number" name="forage_activity" id="forage_activity" min="0" max="5" value="3">
            </div>

            <fieldset>
                <legend>Prey Signal</legend>
                <div>
                    <label for="prey_concentration">Concentration:</label>
                    <select name="prey_concentration" id="prey_concentration">
                        <option value="none" selected>None</option>
                        <option value="scattered">Scattered</option>
                        <option value="concentrated">Concentrated</option>
                    </select>
                </div>
                <div>
                    <label for="prey_vertical_zone">Vertical Zone:</label>
                    <select name="prey_vertical_zone" id="prey_vertical_zone">
                        <option value="surface">Surface</option>
                        <option value="shallow">Shallow</option>
                        <option value="mid" selected>Mid</option>
                        <option value="deep">Deep</option>
                    </select>
                </div>
                <div>
                    <label for="prey_horizontal_zone">Horizontal Zone:</label>
                    <select name="prey_horizontal_zone" id="prey_horizontal_zone">
                        <option value="bank">Bank</option>
                        <option value="near" selected>Near</option>
                        <option value="mid_range">Mid Range</option>
                        <option value="far">Far</option>
                    </select>
                </div>
            </fieldset>

            <br>
            <button type="submit">Submit</button>
        </form>
    </div>
</body>