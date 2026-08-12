# How use image and video

## image
- support formats :
	-  png
    -  jpeg
    - jpg
    - gif
    - webp
    - svg
    - ico 
	
	```markdown
	
	![Pole](images/nature.jpg)
	
	```
	![Pole](images/nature.jpg)
	
	Výslední generovaný kod je :
	
	```html
	
	<p><img src="image.php?token=md%2Fimages%2Fnature.jpg" alt="Pole" /></p>
	
	```

	## video
	- support formats :
	    - mp4 
        - webm
		- ogg
		- ogv
		- mov
		- avi
	
```markdown	
<video src="images/276047_tiny.mp4" controls width="600">
  Váš prohlížeč nepodporuje prvek video.
</video>
```
Výslední generovaný kod je :
	
<video src="images/276047_tiny.mp4" controls width="600">
  Váš prohlížeč nepodporuje prvek video.
</video>

```

<video src="image.php?token=md%2Fimages%2F276047_tiny.mp4" controls width="600">
  Váš prohlížeč nepodporuje prvek video.
</video>   

```

