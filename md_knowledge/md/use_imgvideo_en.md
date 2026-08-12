# How to use images and videos

## Image

* Supported formats:
	* png
	* jpeg
	* jpg
	* gif
	* webp
	* svg
	* ico


```markdown

	![Field](images/nature.jpg)


```

![Field](images/nature.jpg)


The resulting generated code is:
```html

	<p><img src="image.php?token=md%2Fimages%2Fnature.jpg" alt="Field" /></p>


```


## Video


* Supported formats:
	* mp4
	* webm
	* ogg
	* ogv
	* mov
	* avi



```markdown
<video src="images/276047_tiny.mp4" controls width="600">
  Your browser does not support the video tag.
</video>

```

<video src="images/276047_tiny.mp4" controls width="600">
  Your browser does not support the video tag.
</video>


The resulting generated code is:

```

<video src="image.php?token=md%2Fimages%2F276047_tiny.mp4" controls width="600">
  Your browser does not support the video tag.
</video>   


```