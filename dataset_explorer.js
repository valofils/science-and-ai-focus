class DatasetExplorer {
  constructor(canvasId, csvText) {
    this.canvas  = document.getElementById(canvasId);
    this.ctx     = this.canvas.getContext("2d");
    this.data    = this.parseCSV(csvText);
    this.headers = Object.keys(this.data[0]);
    this.xKey    = this.headers[0];
    this.yKey    = this.headers[1];
    this.chart   = null;
    this.render();
  }

  parseCSV(text) {
    const [header, ...rows] = text.trim().split("\n");
    const keys = header.split(",");
    return rows.map(r => {
      const vals = r.split(",");
      return Object.fromEntries(keys.map((k, i) => [k.trim(), +vals[i] || vals[i]]));
    });
  }

  render() {
    if (this.chart) this.chart.destroy();
    this.chart = new Chart(this.canvas, {
      type: "scatter",
      data: {
        datasets: [{
          label: `${this.xKey} vs ${this.yKey}`,
          data: this.data.map(d => ({ x: d[this.xKey], y: d[this.yKey], raw: d })),
          backgroundColor: "rgba(29,158,117,0.55)",
          pointRadius: 6,
        }]
      },
      options: {
        plugins: {
          tooltip: {
            callbacks: {
              label: ctx => Object.entries(ctx.raw.raw)
                .map(([k, v]) => `${k}: ${v}`).join(" | ")
            }
          }
        },
        scales: {
          x: { title: { display: true, text: this.xKey } },
          y: { title: { display: true, text: this.yKey } }
        }
      }
    });
  }

  setAxes(xKey, yKey) {
    this.xKey = xKey;
    this.yKey = yKey;
    this.render();
  }
}

// usage:
// const explorer = new DatasetExplorer("myCanvas", csvString);
// explorer.setAxes("temperature", "reaction_rate");
