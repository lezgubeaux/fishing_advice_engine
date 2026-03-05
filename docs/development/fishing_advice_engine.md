# 🎣 Fishing Advice Engine — Developer Overview

## ⚠️ AI Assistant Mode

- **Restrictive / Advisory Mode:** The system operates as a strict logic gate.
- **Deterministic Outputs:** Zero randomness. Identical input vectors must yield identical advice strings.
- **Input-Driven:** The engine only responds to explicit, normalized input vectors.
- **Agnostic Guidance:** All outputs are property-based (e.g., "high vibration") rather than brand-specific.

---

## 1️⃣ Core Goal

The Fishing Advice Engine provides deterministic, species-specific fishing guidance by synthesizing environmental data and biological behavior.

- **Environmental Condition Matrix (ECM):** The primary logic processor.
- **Species Modifiers:** Fine-tunes the ECM output based on target-specific traits.
- **Structured Advice:** Generates a cohesive "Recipe" for the angler.

**Example Property-Based Guidance:**

> "cast long, retrieve fast, run shallow, mid-size natural bait"

---

## 2️⃣ System Architecture

### 2.1 UI Layer

User input is captured via sliders, toggles, and drag controls, then normalized into a standard vector.

**Example Normalized Input Vector:**
{
"season": "late_spring",
"water_temp": 15,
"water_level": 0,
"clarity": 0.5,
"current": 1,
"wind": 2,
"sun_angle": 0.6,
"cloud_cover": 30,
"pressure_trend": "rising",
"forage_activity": 3
}

### 2.2 ECM Layer (ecm.json)

The ECM acts as the "Truth Table" for the environment.

**Inputs:** Season, water temperature, level, clarity, light, wind, current.

**Optional Prey Signal Mapping:**
Determines forage status based on user observation or sensor data.
{
"concentration": ["none", "scattered", "concentrated"],
"vertical_zone": ["surface", "shallow", "mid", "deep"],
"horizontal_zone": ["bank", "near", "mid_range", "far"]
}

**Derived Outputs:**

- **Biological:** predator depth, activity index, retrieve bias, vibration preference, size bias.
- **Spatial:** resolved prey signal, presentation constraints (cast range, precision priority).

**Inference Rules:**
Environmental conditions -> prey positioning -> probability-weighted inference.

**Horizontal Zone -> Required Cast Range Mapping:**
| Horizontal Zone | Required Cast Range |
| :--- | :--- |
| bank | short |
| near | medium |
| mid_range | long |
| far | max |

### 2.3 Lure Database (lure-master.json)

A property-based taxonomy that allows the engine to suggest categories of gear.

- **Size Classes:** micro -> huge
- **Weight Classes:** light, standard, heavy
- **Materials:** hard, soft, spoon, spinner, jig
- **Hydrodynamics:**
  - **Actions:** tight/wide wobble, tail kick, sliding, rolling, jerky
  - **Vibration:** none -> high
  - **Rattle:** none, soft, strong
- **Presentation:**
  - **Depth Zones:** surface -> structure
  - **Retrieve Styles:** very_slow -> erratic
  - **Color Groups:** natural -> contrast

### 2.4 Species Database (species.json)

Defines the biological constraints and seasonal "filters" for specific fish.

**Example Entry:**
"zander": {
"base_size_cm": [7, 12],
"season_size_adjustments": {
"spring": [7, 11],
"summer": [7, 10],
"autumn": [8, 15],
"winter": [6, 12]
},
"depth_pref": ["mid", "deep"],
"retrieve": "slow_to_medium",
"vibration": "medium",
"active_light": ["dusk_dawn", "night"],
"rattle": false
}

---

## 3️⃣ Deterministic Workflow

1. **Normalize:** UI input -> ECM input vector.
2. **ECM Inference:**
   - Resolve prey positioning.
   - Apply environmental modifiers -> predator depth, activity, retrieve, vibration, size.
3. **Species Adjustment:**
   - Apply seasonal size, depth, retrieve, vibration, and rattle modifiers.
4. **Map to Lure Properties:**
   - Depth -> lure depth zone.
   - Retrieve speed -> hydrodynamic action.
   - Size -> size class.
   - Vibration -> vibration level.
   - Rattle -> yes/no.
5. **Presentation Constraints:**
   - Resolve cast range (short -> max).
   - Set precision flag.
6. **Output:** Generate deterministic, fully traceable guidance vector.

---

## 4️⃣ Output Example

{
"species": "zander",
"cast_range": "long",
"depth_zone": "mid",
"retrieve_style": "slow_to_medium",
"vibration": "medium",
"size_class": "mid",
"color_group": "natural",
"rattle": false
}

---

## 5️⃣ Developer Notes

- **Strict Determinism:** ECM rules and species adjustments are fully deterministic; no randomness allowed.
- **Property Focus:** Lure selection is property-based, never brand-specific.
- **Traceability:** All mappings (depth -> zone, horizontal -> cast) must be lookup-table driven for debugging.
- **Testing:** UI input vectors can be simulated for automated batch advice generation and regression testing.
