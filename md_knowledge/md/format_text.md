# Basic Markdown formatting guide:

## Text Emphasis

### Bold 

```markdown
**Bold:** `**text**` or `__text__`
```

** Bold **  

---


###  Italics
```markdown	
 *Italics:* `*text*` or `_text_`
```
*Italics:*

---

### Bold Italics

```markdown
***Bold Italics:*** `***text***`
```

*** Bold Italics: *** 

---

### Strikethrough
```markdown
 ~~Strikethrough:~~ `~~text~~`
```

~~Strikethrough:~~ 

--- 

## Headings

```markdown
# Heading 1
## Heading 2
### Heading 3
#### Heading 4
##### Heading 5
###### Heading 6
```
---

## Lists

### Unordered List:
```markdown
- Item A
- Item B
```
- Item A  
- Item B  

---

### Ordered List:
```markdown
1. First step
2. Second step
```
1. First step
2. Second step

---

## Link 

```
 [YouTunbe](https://youtube.com)
```

 [YouTunbe](https://youtube.com)

---

## Image

### External image
```markdown
![image](https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRTlOk0OgPHsBewFdIea6fyFu56eT3m_gWUsFBb42Fz8A&s=10)
```
![image](https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRTlOk0OgPHsBewFdIea6fyFu56eT3m_gWUsFBb42Fz8A&s=10)

### Internal image

```markdown
![image](images/nature.jpg)
```
![image](images/nature.jpg)

## Code

### Inline Code

````
``<pre><code class="language-markdown">**Bold:** `**text**` or `__text__`</code></pre>``
````

``<pre><code class="language-markdown">**Bold:** `**text**` or `__text__`</code></pre>``

---
### Code Block:

````
```python
import random

secret = random.randint(1, 10)
guess = int(input("Guess a number (1-10): "))
result = "Correct!" if guess == secret else f"Wrong! It was {secret}."
print(result)
```
````

```python
import random

secret = random.randint(1, 10)
guess = int(input("Guess a number (1-10): "))
result = "Correct!" if guess == secret else f"Wrong! It was {secret}."
print(result)
```

## Quotes, Dividers & Tables  

### Blockquote  

```markdown
> Quoted text
```

> Quoted text

---

### Horizontal Rule:
  
```markdown
---
```
  
 ---

### Table:
  
```markdown
| Header 1 | Header 2 |
| --- | --- |
| Value 1 | Value 2 |
```

| Header 1 | Header 2 |
| --- | --- |
| Value 1 | Value 2 |

---
