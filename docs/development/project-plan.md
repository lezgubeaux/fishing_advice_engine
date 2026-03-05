## 🎯 Development Plan — Simple Version

### **1️⃣ Setup Project**

- Create a project folder with subfolders for data, engine, and ui.
- Place your JSONs inside data/ (ecm.json, lure-master.json, species.json).

### **2️⃣ Load Data**

- Write code to **read all JSON files** into memory.
- Validate that they match expected structures.

### **3️⃣ Build Input Normalizer**

- Convert UI inputs (sliders, toggles, etc.) into the **ECM input vector**.
- Ensure types are correct (numbers, enums, booleans).

### **4️⃣ Implement ECM Inference**

- Take the input vector and apply **inference rules from ecm.json**.
- Output **predator depth, activity, retrieve bias, vibration, size**, and **cast range**.
- Include **prey signal resolution** if present.

### **5️⃣ Apply Species Modifiers**

- Select a species (e.g., zander, pike).
- Adjust: depth, retrieve, vibration, size, rattle, and active light according to **season and species data**.

### **6️⃣ Map to Lure Properties**

- Translate the adjusted properties to **lure characteristics** from lure-master.json:

  - Depth → depth zone
  - Retrieve → retrieve style
  - Size → size class
  - Vibration → vibration level
  - Rattle → yes/no

### **7️⃣ Apply Presentation Constraints**

- Map horizontal zone → required cast range.
- Include **precision requirement** if necessary.

### **8️⃣ Output Guidance**

- Combine all information into a **deterministic guidance object**:

Plain textANTLR4BashCC#CSSCoffeeScriptCMakeDartDjangoDockerEJSErlangGitGoGraphQLGroovyHTMLJavaJavaScriptJSONJSXKotlinLaTeXLessLuaMakefileMarkdownMATLABMarkupObjective-CPerlPHPPowerShell.propertiesProtocol BuffersPythonRRubySass (Sass)Sass (Scss)SchemeSQLShellSwiftSVGTSXTypeScriptWebAssemblyYAMLXML`  {  "species": "zander",  "cast_range": "long",  "depth_zone": "mid",  "retrieve_style": "slow_to_medium",  "vibration": "medium",  "size_class": "mid",  "color_group": "natural",  "rattle": false}  `

### **9️⃣ Testing**

- Simulate different environmental conditions to **verify deterministic behavior**.
- Check species-specific outputs and consistency with rules.

### **🔟 UI Integration**

- Connect the engine to your **sliders, toggles, and drag controls**.
- Ensure **real-time updates** of guidance when inputs change.

This plan keeps everything **simple, deterministic, and traceable**.

If you want, I can also make a **tiny visual flowchart** showing this plan in one page for developers — it helps see the workflow at a glance. Do you want me to do that?
