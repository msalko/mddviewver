# MD Viewer for knowledge base library of md files

## Project Godel

* Project named after the prominent mathematician Kurt Gödel

## Project Goal

* The goal of the project is to provide access to a knowledge library composed of MD files.
* Personally, I use a knowledge library stored in a directory structure that contains md files.

## What is a .md file

* ".md" files are lightweight, fast note formatting in the style of HTML.
* md files are part of many development and knowledge systems such as GitHub / GitLab.
* Output in .md syntax is supported by AI tools like:
* ChatGPT (OpenAI)
* Claude (Anthropic)
* Gemini (Google)
* Perplexity AI
* DeepSeek


* Simple .md syntax allows for writing notes easily.

## What platform does the project run on

* The core of the project is written in PHP.
* I use it for personal use on websites:
* on Win11 via [XAMPP](https://www.apachefriends.org/)
* on Android via [KSWEB](https://www.kslabs.ru/)


* Experimentally, I also use it on my public website (see "How to modify Gödel for use on a public website").

## How to get started

1. Create your own directory structure to store md files and secondary files such as images, videos, and attachments.
2. Copy the `md_viewer` directory to a location accessible to your personal or public website.
3. In the `config.php` file, set the absolute path to the root directory of the md knowledge base. For example on Win11:

$default_directory = 'c:/md_knowledge/';

The path must strictly end with a trailing slash "/".
4. **For a public web server, permanently delete the `dictionary.php` file! Otherwise, your site risks being compromised.**
5. Everything is ready for operation. Start or set up automatic launch of the web server.
Simply enter the following in your browser (e.g. for Win11): `http://localhost:8052/md_znalosti/`

## Web structure of project Gödel

* config.php
* Starts the session
* Sets `$_SESSION['active_dir']`


* dictionary.php
* Allows changing the root md knowledge base (e.g., if data is stored on a flash drive or SSD)
* Sets `$_SESSION['active_dir']`


* image.php
* Allows loading a video or image from the server while hiding the physical directory path of the file
* Parameter `token` - relative path to the requested file including extension
* Example parameter: `image.php?token=md/images/nature.jpg`
* Called when referencing an image or document from `md_token.php`


* index.php
* Main entry script
* Scans and displays the directory and its .md files according to `$_SESSION['active_dir']`
* Displays `index.md` automatically when a directory is selected
* Contains a resizable left sidebar
* The left sidebar is split into a top panel (showing relative directory path and file list)
* Clicking an entry selects the directory or file
* The gear icon triggers `dictionary.php`


* md_token.php
* Loads a document with the `.md` extension
* Path to the document must be passed as the `token` parameter without the file extension
* Example: `md_token.php?token=md/format_text`
* The left panel is partially hidden and displays at its default or last known width when clicking the arrow button
* Clicking text in the left panel focuses the right panel



## How to modify Gödel for a public web server

* Based on settings via the Apache web tool.
* The goal is to prevent potential attackers from hacking your site.
* Recommended security measures:

1. Delete the `dictionary.php` file. This prevents changing the root directory via Apache.
2. Obfuscate the root directory path of the knowledge base into an unreadable path accessible strictly by Apache. E.g.: `c:/78hsdf7645kbcsdu6/`
3. Place a `.htaccess` file inside the root directory with the following content recommended:

```
Require local

```

This restricts access exclusively to local software (e.g., Apache) and blocks external access.
4. Do not use direct file links; use PHP scripts instead:

* **md_token.php**
* Example:



```
http://localhost:8052/md_znalosti/md_token.php?token=md%2Ftop

or 
http://localhost:8052/md_znalosti/md_token.php?token=md/top

```

[md/top document](http://localhost:8052/md_znalosti/md_token.php?token=md/top)

* **image.php**
* Example:



```
image.php?token=md%2Fimages%2Fnature.jpg

or

image.php?token=md/images/nature.jpg

```
