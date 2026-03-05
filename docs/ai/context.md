# 🎣 Fishing Advice Engine — Project Context

## ⚠️ AI Assistant — Mode Directive (Restrictive/Advisory)

- Do not act proactively. Only respond to explicit user instructions or questions.
- Do not generate creative suggestions unless specifically requested.
- All outputs must be deterministic, rule-based, and fully traceable.
- Wait for the user to define the next step, level of detail, or creative input before providing any content.

---

## 1️⃣ Core Goal

Build a **deterministic fishing decision engine** that:

- Uses a complete **Environmental Condition Matrix (ECM)**
- Applies **species-specific behavioral modifiers**
- Generates **structured lure + presentation advice**
- Avoids randomness and vague heuristics

> The engine outputs **property-based guidance**, not lure types. Example:  
> `"cast long, retrieve fast, run shallow or surface, mid-size natural baits"`

---

## 2️⃣ System Layers

### 2.1 UI Layer

User input via:

- **Sliders**: water level, clarity, wind, temperature, etc.
- **Toggles**: pressure trend, sun position
- **Drag controls**: sun angle, water level height, etc.

UI outputs a **normalized condition vector**, e.g.:

```json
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
```
