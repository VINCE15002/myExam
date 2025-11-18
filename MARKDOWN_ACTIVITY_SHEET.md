# Markdown Syntax Activity Sheet
## Complete Guide to Markdown Formatting

### Table of Contents
1. [Headers](#1-headers)
2. [Text Styling](#2-text-styling)
3. [Lists](#3-lists)
4. [Links and Images](#4-links-and-images)
5. [Code Blocks](#5-code-blocks)
6. [Tables](#6-tables)
7. [Blockquotes](#7-blockquotes)
8. [Horizontal Rules](#8-horizontal-rules)
9. [Task Lists](#9-task-lists)
10. [Escaping Characters](#10-escaping-characters)

---

## 1. Headers

### Syntax Examples

```markdown
# H1 - Main Header
## H2 - Subheader
### H3 - Section Header
#### H4 - Subsection
##### H5 - Minor Header
###### H6 - Smallest Header
```

### Output:
# H1 - Main Header
## H2 - Subheader
### H3 - Section Header
#### H4 - Subsection
##### H5 - Minor Header
###### H6 - Smallest Header

**Note:** H1 and H2 can also be created using `===` and `---` respectively.

```markdown
H1 Alternative
==============

H2 Alternative
--------------
```

---

## 2. Text Styling

### Bold Text

```markdown
**This is bold text**
__This is also bold text__
```

**Output:** **This is bold text** and __This is also bold text__

### Italic Text

```markdown
*This is italic text*
_This is also italic text_
```

**Output:** *This is italic text* and _This is also italic text_

### Bold and Italic Combined

```markdown
***This is bold and italic***
___This is also bold and italic___
**_This is bold and italic_**
*__This is also bold and italic__*
```

**Output:** ***This is bold and italic*** and ___This is also bold and italic___

### Strikethrough

```markdown
~~This text is crossed out~~
```

**Output:** ~~This text is crossed out~~

### Inline Code

```markdown
Use `print()` to display output in Python.
```

**Output:** Use `print()` to display output in Python.

### Highlights

```markdown
==This text is highlighted==
```

**Output:** ==This text is highlighted== (requires extended Markdown)

---

## 3. Lists

### Unordered Lists

```markdown
- Item one
- Item two
- Item three

* Alternative bullet
* Another bullet

+ Another style
+ One more
```

**Output:**
- Item one
- Item two
- Item three

* Alternative bullet
* Another bullet

+ Another style
+ One more

### Ordered Lists

```markdown
1. First item
2. Second item
3. Third item
   1. Nested item
   2. Another nested item
4. Back to main list
```

**Output:**
1. First item
2. Second item
3. Third item
   1. Nested item
   2. Another nested item
4. Back to main list

### Mixed Lists

```markdown
1. First ordered item
   - Nested unordered item
   - Another nested item
2. Second ordered item
   - More nested items
```

**Output:**
1. First ordered item
   - Nested unordered item
   - Another nested item
2. Second ordered item
   - More nested items

---

## 4. Links and Images

### Links

**Inline Link:**
```markdown
[Visit GitHub](https://github.com)
```

**Output:** [Visit GitHub](https://github.com)

**Link with Title:**
```markdown
[Visit Laravel Docs](https://laravel.com/docs "Laravel Documentation")
```

**Output:** [Visit Laravel Docs](https://laravel.com/docs "Laravel Documentation")

**Reference-Style Link:**
```markdown
This is a [reference link][1]

[1]: https://example.com "Example Website"
```

**Output:** This is a [reference link][1]

### Images

**Basic Image:**
```markdown
![Alt text](path/to/image.jpg)
```

**Image with Link:**
```markdown
[![Alt text](image.png)](https://example.com)
```

**Image with Size:**
```markdown
<img src="image.png" width="300" height="200" />
```

---

## 5. Code Blocks

### Inline Code

```markdown
Use `php artisan serve` to start the server.
```

**Output:** Use `php artisan serve` to start the server.

### Fenced Code Blocks

**Basic Code Block:**
```markdown
```
function hello() {
    console.log("Hello, World!");
}
```
```

**Syntax-Highlighted Code Block:**
````markdown
```javascript
function greet(name) {
    return `Hello, ${name}!`;
}
```

```python
def greet(name):
    return f"Hello, {name}!"
```

```php
<?php
function greet($name) {
    return "Hello, {$name}!";
}
```

```bash
# Start Laravel development server
php artisan serve

# Run migrations
php artisan migrate
```
````

### Output:
```javascript
function greet(name) {
    return `Hello, ${name}!`;
}
```

```python
def greet(name):
    return f"Hello, {name}!"
```

```php
<?php
function greet($name) {
    return "Hello, {$name}!";
}
```

```bash
# Start Laravel development server
php artisan serve

# Run migrations
php artisan migrate
```

---

## 6. Tables

### Basic Table

```markdown
| Header 1 | Header 2 | Header 3 |
|----------|----------|----------|
| Cell 1   | Cell 2   | Cell 3   |
| Cell 4   | Cell 5   | Cell 6   |
```

**Output:**

| Header 1 | Header 2 | Header 3 |
|----------|----------|----------|
| Cell 1   | Cell 2   | Cell 3   |
| Cell 4   | Cell 5   | Cell 6   |

### Table Alignment

```markdown
| Left Aligned | Center Aligned | Right Aligned |
|:-------------|:--------------:|--------------:|
| Left         | Center         | Right         |
| Data         | Data           | Data          |
```

**Output:**

| Left Aligned | Center Aligned | Right Aligned |
|:-------------|:--------------:|--------------:|
| Left         | Center         | Right         |
| Data         | Data           | Data          |

---

## 7. Blockquotes

### Basic Blockquote

```markdown
> This is a blockquote.
> It can span multiple lines.
```

**Output:**
> This is a blockquote.
> It can span multiple lines.

### Nested Blockquotes

```markdown
> Main quote
>> Nested quote
>>> Even deeper quote
```

**Output:**
> Main quote
>> Nested quote
>>> Even deeper quote

### Blockquote with Multiple Paragraphs

```markdown
> First paragraph of the quote.
> 
> Second paragraph of the quote.
> 
> Third paragraph continues the quote.
```

**Output:**
> First paragraph of the quote.
> 
> Second paragraph of the quote.
> 
> Third paragraph continues the quote.

---

## 8. Horizontal Rules

```markdown
---
***
___
```

**Output:**

---

***

___

---

## 9. Task Lists

### Basic Task Lists

```markdown
- [x] Completed task
- [x] Another completed task
- [ ] Incomplete task
- [ ] Another incomplete task
```

**Output:**
- [x] Completed task
- [x] Another completed task
- [ ] Incomplete task
- [ ] Another incomplete task

---

## 10. Escaping Characters

### Special Characters

If you want to display literal characters that have special meaning in Markdown:

```markdown
\*This is not italic\*
\#This is not a header\#
\*emphasis\* becomes \*emphasis\*
```

**Output:**
\*This is not italic\*
\#This is not a header\#
\*emphasis\* becomes \*emphasis\*

---

## Advanced Markdown Features

### Line Breaks

```markdown
This is a sentence.
This is another sentence.

This creates a new paragraph.

Use two spaces at the end of a line  
to create a line break.
```

**Output:**
This is a sentence.
This is another sentence.

This creates a new paragraph.

Use two spaces at the end of a line  
to create a line break.

### Abbreviations (HTML)

```markdown
<abbr title="HyperText Markup Language">HTML</abbr>
<abbr title="Cascading Style Sheets">CSS</abbr>
```

**Output:**
<abbr title="HyperText Markup Language">HTML</abbr>
<abbr title="Cascading Style Sheets">CSS</abbr>

### Definition Lists (Extended Markdown)

```markdown
Term 1
: Definition 1
: Definition 2

Term 2
: Definition 3
```

### Math (Mathematical Notation)

```markdown
Inline math: $E = mc^2$

Display math:
$$
\int_{-\infty}^{\infty} e^{-x^2} dx = \sqrt{\pi}
$$
```

**Output:**
Inline math: $E = mc^2$

Display math:
$$
\int_{-\infty}^{\infty} e^{-x^2} dx = \sqrt{\pi}
$$

---

## Activity Exercises

### Exercise 1: Create a README for a Project
Create a complete README.md file for a personal project using all the Markdown features covered above.

### Exercise 2: Format Documentation
Take a plain text document and convert it into properly formatted Markdown.

### Exercise 3: Create a Table
Create a table comparing Markdown, HTML, and plain text.

| Feature | Markdown | HTML | Plain Text |
|---------|----------|------|------------|
| Headers | `# Header` | `<h1>Header</h1>` | N/A |
| Links | `[text](url)` | `<a href="">text</a>` | Just URL |

### Exercise 4: Code Documentation
Write documentation for a code snippet using Markdown:

```php
<?php
class User {
    private $name;
    
    public function getName() {
        return $this->name;
    }
}
```

**Documentation:**
- **Class:** `User` - Represents a user in the system
- **Property:** `$name` - Stores the user's name (private)
- **Method:** `getName()` - Returns the user's name

---

## Quick Reference Cheat Sheet

### Most Common Markdown Syntax

| Element | Syntax | Example |
|---------|--------|---------|
| **Bold** | `**text**` | **text** |
| *Italic* | `*text*` | *text* |
| ~~Strikethrough~~ | `~~text~~` | ~~text~~ |
| `Code` | `` `code` `` | `code` |
| [Link](url) | `[text](url)` | [Link](url) |
| ![Image](src) | `![alt](src)` | ![Image](src) |
| H1 | `# Header` | # Header |
| > Quote | `> text` | > text |
| - List | `- item` | - item |
| 1. List | `1. item` | 1. item |
| Code Block | ` ```code``` ` | ```code``` |
| Table | `\|col\|` | \|col\| |
| HR | `---` | --- |

---

## Tips and Best Practices

1. **Use consistent heading hierarchy** - Don't jump from H1 to H4
2. **Keep line length reasonable** - Around 80-100 characters
3. **Use meaningful alt text** for images
4. **Link to other sections** using anchors: `[link](#heading)`
5. **Escape special characters** when needed: `\*`
6. **Use fenced code blocks** instead of indented code for better compatibility
7. **Keep tables simple** - Complex tables are hard to read
8. **Use task lists** for project management in markdown
9. **Add horizontal rules** to separate major sections
10. **Test your markdown** in GitHub, GitLab, or your editor

---

## Markdown Flavors

Different platforms support different Markdown features:

- **GitHub Flavored Markdown (GFM)** - Tables, task lists, code fences
- **CommonMark** - Standardized Markdown specification
- **MultiMarkdown** - Extensions for citations, metadata
- **Pandoc Markdown** - LaTeX and scientific features

---

**Created for:** Learning and Documentation  
**Purpose:** Reference Guide for Markdown Syntax  
**Last Updated:** 2024

