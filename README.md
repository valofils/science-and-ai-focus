# science-ai-tools

A collection of AI-assisted coding tools built for interdisciplinary science and research workflows. Each tool is self-contained, production-ready, and designed to slot into a research lab, science blog, or data pipeline with minimal setup.

---

## Projects

| File | Language | Purpose |
|------|----------|---------|
| `summarise_papers.py` | Python | Batch-summarise research abstracts using the Claude API |
| `dataset_explorer.js` | JavaScript | Interactive scatter plot explorer for CSV research data |
| `BlogGenerator.php` | PHP | AI-powered science blog post generator with caching |

---

## 1. Research Paper Summariser (`summarise_papers.py`)

Reads a folder of plain-text research abstracts and uses the Claude API to extract the key finding, methodology, and interdisciplinary relevance score for each one. Outputs a dated markdown report.

### Requirements

- Python 3.10+
- `anthropic` library

```bash
pip install anthropic
```

### Setup

Set your Anthropic API key as an environment variable:

```bash
export ANTHROPIC_API_KEY="your-key-here"
```

### Usage

1. Create a folder called `abstracts/` in the same directory as the script.
2. Add your abstracts as plain `.txt` files (one abstract per file).
3. Run the script:

```bash
python summarise_papers.py
```

A markdown report named `summary_YYYY-MM-DD.md` will be created in the current directory.

### Example output

```
# Research Summary — 2026-05-07

## entropy_and_evolution
Finding: Entropy gradients drive the emergence of self-replicating biological structures.
Method: Thermodynamic modelling combined with agent-based simulation.
Relevance: 9/10 — Directly bridges physics and evolutionary biology, a core theme in interdisciplinary AI/science research.

## neural_plasticity_2024
Finding: Synaptic pruning during adolescence is regulated by astrocyte signalling.
Method: In-vivo fluorescence microscopy on mouse models.
Relevance: 7/10 — Relevant to AI models of learning and neural network pruning strategies.
```

### Customisation

To change the extraction format, edit the `PROMPT` constant at the top of the script. The model, token limit, and input folder are all easy to adjust.

---

## 2. Dataset Explorer (`dataset_explorer.js`)

A zero-dependency JavaScript class that loads a CSV string and renders an interactive scatter plot using Chart.js. Drop it into any webpage — no build step, no framework.

### Requirements

- [Chart.js](https://www.chartjs.org/) loaded on the page (CDN link below)

### Setup

Add Chart.js to your HTML page:

```html
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script src="dataset_explorer.js"></script>
```

### Usage

```html
<canvas id="myChart" width="800" height="400"></canvas>

<script>
  const csv = `temperature,reaction_rate,pressure
22,0.45,101
37,0.89,101
50,1.32,102
65,1.78,103`;

  const explorer = new DatasetExplorer("myChart", csv);

  // Dynamically change which columns are plotted
  explorer.setAxes("pressure", "reaction_rate");
</script>
```

### Features

- Parses any CSV in-browser — no server or pre-processing needed
- X and Y axes are swappable at runtime via `setAxes(xKey, yKey)`
- Hovering a data point shows all column values for that row
- Lightweight — the class itself is under 60 lines

### Extending it

To add axis selector dropdowns, iterate `explorer.headers` to build `<select>` elements and call `setAxes()` on change. A full example:

```javascript
const xSelect = document.getElementById("x-axis");
explorer.headers.forEach(h => {
  const opt = document.createElement("option");
  opt.value = opt.textContent = h;
  xSelect.appendChild(opt);
});
xSelect.addEventListener("change", () => {
  explorer.setAxes(xSelect.value, ySelect.value);
});
```

---

## 3. AI Blog Post Generator (`BlogGenerator.php`)

A PHP class that calls the Claude API to generate structured science and philosophy blog posts. Accepts a topic, audience level, and tone. Returns a parsed array with title, intro, body paragraphs, conclusion, and tags. Results are cached to disk to avoid repeat API calls.

### Requirements

- PHP 8.0+
- `curl` extension enabled (standard on most hosts)
- An Anthropic API key

### Setup

Set your API key as an environment variable (recommended) or pass it directly:

```bash
export ANTHROPIC_API_KEY="your-key-here"
```

### Usage

```php
<?php
require_once 'BlogGenerator.php';

$gen = new BlogGenerator($_ENV['ANTHROPIC_API_KEY']);

$post = $gen->generate(
    topic:    "The role of entropy in biological evolution",
    tone:     "philosophical and engaging",
    audience: "educated non-specialist"
);

echo "<h1>" . htmlspecialchars($post['title']) . "</h1>";
echo "<p>" . htmlspecialchars($post['intro']) . "</p>";

foreach ($post['body'] as $paragraph) {
    echo "<p>" . htmlspecialchars($paragraph) . "</p>";
}

echo "<p><em>" . htmlspecialchars($post['conclusion']) . "</em></p>";

$tags = implode(", ", array_map('htmlspecialchars', $post['tags']));
echo "<p>Tags: {$tags}</p>";
```

### Return structure

```php
[
  "title"      => "Entropy and the Arrow of Life",
  "intro"      => "Why does life seem to defy the universe's tendency toward disorder?...",
  "body"       => [
    "Paragraph one...",
    "Paragraph two...",
    "Paragraph three..."
  ],
  "conclusion" => "Far from being life's enemy, entropy may be its silent architect.",
  "tags"       => ["entropy", "evolution", "thermodynamics", "philosophy of science"]
]
```

### Caching

Generated posts are cached as JSON files in `/tmp/blog_cache/` by default. The cache key is an MD5 hash of the topic + tone + audience combination. To regenerate a post, delete the corresponding `.json` file from the cache directory or pass a custom cache path:

```php
$gen = new BlogGenerator($_ENV['ANTHROPIC_API_KEY'], '/var/cache/my_blog');
```

### Customisation

- Change `$model` inside the class to switch Claude models.
- Edit `$systemPrompt` to adjust the writing persona (e.g. "You are a physics professor writing for a general audience").
- Modify the JSON structure in `$userPrompt` to add new fields like `reading_time` or `pull_quote`.

---

## Environment variables summary

| Variable | Used by | Description |
|----------|---------|-------------|
| `ANTHROPIC_API_KEY` | `summarise_papers.py`, `BlogGenerator.php` | Your Anthropic API key |

---

## Project structure

```
science-ai-tools/
├── summarise_papers.py   # Python — abstract batch summariser
├── dataset_explorer.js   # JavaScript — CSV scatter plot explorer
├── BlogGenerator.php     # PHP — AI blog post generator
├── abstracts/            # (create this) folder for .txt abstract files
└── README.md
```

---

## Notes on AI-assisted development

These tools were built using Claude as a coding assistant — for prompt design, edge-case handling, and output validation. The workflow demonstrates how AI assistance can accelerate development of research and science-facing tools without sacrificing code quality or maintainability.

---

## License

MIT — free to use, modify, and adapt for research or commercial purposes.
