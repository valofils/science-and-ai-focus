import os, anthropic
from datetime import date
from pathlib import Path

client = anthropic.Anthropic()

PROMPT = """You are a scientific research assistant.
Given an abstract, extract:
1. Key finding (1 sentence)
2. Methodology (1 sentence)
3. Relevance to interdisciplinary AI/science research (score 1-10, with reason)

Respond in this exact format:
Finding: ...
Method: ...
Relevance: X/10 — reason"""

def summarise_abstract(text: str) -> str:
    msg = client.messages.create(
        model="claude-sonnet-4-20250514",
        max_tokens=300,
        messages=[{"role": "user", "content": f"{PROMPT}\n\nAbstract:\n{text}"}]
    )
    return msg.content[0].text

def process_folder(folder: str = "abstracts") -> None:
    out_lines = [f"# Research Summary — {date.today()}\n"]
    files = sorted(Path(folder).glob("*.txt"))

    for f in files:
        print(f"Processing {f.name}...")
        abstract = f.read_text(encoding="utf-8").strip()
        summary  = summarise_abstract(abstract)
        out_lines.append(f"## {f.stem}\n{summary}\n")

    report = Path(f"summary_{date.today()}.md")
    report.write_text("\n".join(out_lines), encoding="utf-8")
    print(f"\nReport saved to {report}")

if __name__ == "__main__":
    process_folder()
