<?php
include("index.html");
?>
<html>
<body background="ab.jpg">
<br/><br/><br/>
<script type="text/javascript">
var slideimages=new Array()
function slideshowimages()
{
for (i=0;i<slideshowimages.arguments.length;i++)
{
slideimages[i]=new Image()
slideimages[i].src=slideshowimages.arguments[i]
}
}
</script>
<center>
<img src="b1.jpg" alt="Slideshow Image Script" title="Slideshow Image Script" name="slide" border=2 border color="red" width=1000 height=500>
<script type="text/javascript">
slideshowimages("p1.jpg","p2.jpg","p3.jpg","p4.jpg")
var slideshowspeed=2000
var whichimage=0
function slideit()
{
if (!document.images)
return
document.images.slide.src=slideimages[whichimage].src
if (whichimage<slideimages.length-1)
whichimage++
else
whichimage=0
setTimeout("slideit()",slideshowspeed)
}
slideit()
</script>
</center>
</body>
</html>

