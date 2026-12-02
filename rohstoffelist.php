<!DOCTYPE html>
<HTML>
<HEAD>
<LINK REL='Stylesheet' HREF='./style/style1.css'>
<LINK REL='Stylesheet' HREF='./style/map.css'>
<LINK REL='icon' HREF='favicon.png' TYPE='image/png'>
<LINK REL='SHORTCUT ICON' HREF='favicon.ico'>
<meta http-equiv='cache-control' content='no-cache'>
<meta http-equiv='pragma' content='no-cache'>
<meta http-equiv='content-language' content='de'>
<TITLE>Verbrannte Zone 3 - Body</TITLE>
</HEAD>
<BODY lang='' class='  '><script type="text/javascript">
<!--
function openInfoBox(URL) {
    F1 = window.open(URL+'&popup=1', "infobox", "width=800,height=600,left=150,top=50,dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
    F1.focus();
}
function openHelpBox(URL) {
    F1 = window.open(URL+'&popup=1', "helpbox", "width=600,height=400,left=150,top=100,dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
    F1.focus();
}
function openDynaBox(URL, TARGET, width, height, left, top) {
    F1 = window.open(URL+'&popup=1', TARGET, "width=" + width + ",height=" + height + ",left=" + left + ",top=" + top + ",dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
    F1.focus();
}

var objDrag = null;       // Element, über dem Maus bewegt wurde
var mouseX   = 0;         // X-Koordinate der Maus
var mouseY   = 0;         // Y-Koordinate der Maus
var offX = 0;             // X-Offset des Elements, das geschoben werden soll
var offY = 0;             // Y-Offset des Elements, das geschoben werden soll
var resize = 0;			  // 0 = verschieben, 1 = grösse ändern
var objWidth = 0;         // Zwischenspeicherung der Objektbreite
var objHeight = 0;         // Zwischenspeicherung der ObjektHöhe
var fixed = false;        // Fenster ist angegeftet

IE = document.all&&!window.opera;
DOM = document.getElementById&&!IE;

function init(){
    // Initialisierung der Überwachung der Events
    document.onmousemove = doDrag;
    document.onmouseup = stopDrag;
}
// Wird aufgerufen, wenn die Maus über einer Box gedrückt wird

// Wird ausgeführt, wenn die Maus bewegt wird
function doDrag(ereignis) {
    // Aktuelle Mauskoordinaten bei Mausbewegung ermitteln
    mouseX = (IE) ? window.event.clientX : ereignis.pageX;
    mouseY = (IE) ? window.event.clientY : ereignis.pageY;

	var tempX = 0;
	var tempY = 0;
	var bez = "";

    // Wurde die Maus über einem Element gedrück, erfolgt eine Bewegung
    if (objDrag != null) {

    	if(resize == 0){

            //objDrag.style.width = "600px";
            //objDrag.width = "600px";
            //bez = objDrag.id;
            //objWidth = document.getElementById(bez + "-content").clientWidth;

            // Element neue Koordinaten zuweisen
            tempX = mouseX - offX;
            if(tempX < 0){tempX = 0;}
            if(tempX > document.body.scrollWidth - objDrag.clientWidth){tempX = document.body.scrollWidth - objDrag.clientWidth;}
            objDrag.style.left = (tempX) + "px";

            tempY = mouseY - offY;
            if(tempY < 0){tempY = 0;}
            if(tempY > document.body.scrollHeight - objDrag.clientHeight){tempY = document.body.scrollHeight - objDrag.clientHeight;}
            objDrag.style.top = (tempY) + "px";
        }
        else if(resize >= 1){
            bez = objDrag.id;
            if(resize == 1 || resize == 3){
                tempX = objWidth - parseInt(objDrag.style.left) + mouseX - offX;
                if(tempX < 75){tempX = 75;}
                document.getElementById(bez + "-content").style.width = tempX + "px";
                document.getElementById(bez + "-title").style.width = tempX + "px";
            }
            if(resize == 2 || resize == 3){
                tempY = objHeight - parseInt(objDrag.style.top) + mouseY - offY;
                if(tempY < 75){tempY = 75;}
                document.getElementById(bez + "-content").style.height = tempY + "px";
			}
			
			autoScroll(bez);
        }


    	// Position in Statusleiste ausgeben
    	//window.status = "Box-Position: " + objDrag.style.left + ", " + objDrag.style.top + " / " + objDrag.clientWidth + ", " + objDrag.clientHeight;
    	//window.status = "Debug: " + document.body.offsetHeight + " / " + document.body.clientHeight + " / " + document.body.scrollHeight + " / " + tempY;
    }

    if(document.getElementById('hoverwindow')){
    	autoSize('hoverwindow');
    }
}
// Wird ausgeführt, wenn die Maustaste losgelassen wird
function stopDrag(ereignis) {
    // Objekt löschen -> beim Bewegen der Maus wird Element nicht mehr verschoben
    objDrag = null;
}
function setPosition(objname, left, top) {
	if(!fixed){
		document.getElementById(objname).style.top = top + "px";
		document.getElementById(objname).style.left = left + "px";
	}
}

if(self==top){
	document.body.className = document.body.className + ' popup';
}
function closeWindows(objname) {
	document.getElementById(objname).style.display = "none";
}
function startDrag(objElem) {

    // Objekt der globalen Variabel zuweisen -> hierdurch wird Bewegung möglich
    objDrag = objElem;

    // Offsets im zu bewegenden Element ermitteln
    offX = mouseX - objDrag.offsetLeft;
    offY = mouseY - objDrag.offsetTop;
    resize = 0;
}
function rePosition(objname) {
	//autoSize(objname);
	
	fixed = !fixed;
	Pfeilover();	
	
	
	if(fixed){
		document.getElementById(objname).style.position='fixed';
		
		var tmptop = parseInt(document.getElementById(objname).style.top) - parseInt(document.documentElement.scrollTop) ;
		var tmpleft = parseInt(document.getElementById(objname).style.left) - parseInt(document.documentElement.scrollLeft);
		document.getElementById(objname).style.top = tmptop	+ "px";
		document.getElementById(objname).style.left = tmpleft + "px";
	}
	else{
		document.getElementById(objname).style.position='absolute';
			
		var tmptop = parseInt(document.getElementById(objname).style.top) + parseInt(document.documentElement.scrollTop) ;
		var tmpleft = parseInt(document.getElementById(objname).style.left) + parseInt(document.documentElement.scrollLeft);
		document.getElementById(objname).style.top = tmptop	+ "px";
		document.getElementById(objname).style.left = tmpleft + "px";
	}
}
function Pfeilover() {
	if(fixed)
		document.getElementById('pfeil').src='design/fr-ol-pfeilb2.png';
	else
		document.getElementById('pfeil').src='design/fr-ol-pfeil2.png';
}
function Pfeilout() {
	if(fixed)
		document.getElementById('pfeil').src='design/fr-ol-pfeilb1.png';
	else
		document.getElementById('pfeil').src='design/fr-ol-pfeil1.png';
}
function startResize(objElem, resizetyp) {
	var bez = "";

    // Objekt der globalen Variabel zuweisen -> hierdurch wird Bewegung möglich
    objDrag = objElem;

    // Offsets im zu bewegenden Element ermitteln
    offX = mouseX - objDrag.offsetLeft;
    offY = mouseY - objDrag.offsetTop;
    resize = resizetyp;

	bez = objElem.id;
    objWidth = document.getElementById(bez + "-content").offsetWidth;
	objHeight = document.getElementById(bez + "-content").offsetHeight;
	
}function autoSize(objname) {
	document.getElementById(objname + "-content").style.width = 50 + "px";
	document.getElementById(objname + "-content").style.height = 50 + "px";
	document.getElementById(objname + "-content").style.width = document.getElementById(objname + "-content").scrollWidth + "px";
	document.getElementById(objname + "-title").style.width = document.getElementById(objname + "-content").scrollWidth + "px";
	document.getElementById(objname + "-content").style.height = document.getElementById(objname + "-content").scrollHeight + "px";
	autoPosition(objname);
	autoScroll(objname);
}
function autoScroll(objname) {
	document.getElementById(objname + "-content").style.overflow = "hidden";

	if(document.getElementById(objname + "-content").scrollWidth > document.getElementById(objname + "-content").clientWidth + 10){
		document.getElementById(objname + "-content").style.overflow = "scroll";
	}
	else if(document.getElementById(objname + "-content").scrollHeight > document.getElementById(objname + "-content").clientHeight + 10){
		document.getElementById(objname + "-content").style.overflow = "scroll";
	}
}
function autoPosition(objname) {
	var rechts = 0;
	var unten = 0;
	var posX = 0;
	var posY = 0;
	
	
	if (mouseX * 2 > document.body.scrollWidth){
		rechts = 0;
	}
	else {
		rechts = 1;
	}
	if (mouseY * 2 > document.body.scrollHeight){
		unten = 0;
	}
	else {
		unten = 1;
	}
	if(rechts == 1 && unten == 1){
		posX = mouseX + 10;
		posY = mouseY + 10;
	}
	else if(rechts == 0 && unten == 1){
		posX = mouseX - document.getElementById(objname).clientWidth - 10;
		posY = mouseY + 10;
	}
	else if(rechts == 0 && unten == 0){
		posX = mouseX - document.getElementById(objname).clientWidth - 10;
		posY = mouseY - document.getElementById(objname).clientHeight - 10;
	}
	else if(rechts == 1 && unten == 0){
		posX = mouseX + 10;
		posY = mouseY - document.getElementById(objname).clientHeight - 10;
	}
	if(posX < 0){posX = 0;}	if(posY < 0){posY = 0;}	setPosition(objname, posX, posY);
	
	
	//window.status = "Box-Position: " + mouseX + ", " + mouseY + " / " + document.getElementById(objname).clientWidth + ", " + document.getElementById(objname).clientHeight;
}
init();
//-->
</script>
<div id='clickwindow' style='left:0px;top:0px;position:absolute;z-index:1500;display:none;'>
<table cellspacing='0' cellpadding='0' border='0'>
<tr style='line-height:0px;'>
<td style='line-height:0px;'>
<img id='pfeil' src='design/fr-ol-pfeil1.png' border='0' alt='back' style='cursor:pointer;' onclick="rePosition('clickwindow')" onmouseover="Pfeilover();" onmouseout="Pfeilout();"></td>
<td style='line-height:0px;background-image:url(design/fr-om.png); background-repeat:repeat-x; cursor:move; font-weight:bold; text-align:left; vertical-align:middle;' onmousedown="startDrag(document.getElementById('clickwindow'));">
<div class='textleft' style='width:200px;overflow:hidden;white-space:nowrap;' id='clickwindow-title'>Titel</div>
</td>
<td style='line-height:0px;'>
<img src='design/fr-x1.png' border='0' alt='close' style='cursor:pointer;' onclick="closeWindows('clickwindow')" onmouseover="this.src='design/fr-x2.png';" onmouseout="this.src='design/fr-x1.png';"></td>
</tr>
<tr>
<td style='background-image:url(design/fr-lm.png); background-repeat:repeat-y;'>
</td>
<td style='background-image:url(design/fr-m.png); background-repeat:repeat; text-align:left;'>
<div class='textleft' id='clickwindow-content' style='width:200px; height:200px; overflow:auto;'>Inhalt</div>
</td>
<td style='background-image:url(design/fr-rm.png); background-repeat:repeat-y; cursor:e-resize; vertical-align:middle;' onmousedown="startResize(document.getElementById('clickwindow'), 1);">
</td>
</tr>
<tr>
<td>
<img src='design/fr-ul.png' border='0' alt=''>
</td>
<td style='background-image:url(design/fr-um.png); background-repeat:repeat-x; cursor:s-resize; vertical-align:middle;' onmousedown="startResize(document.getElementById('clickwindow'), 2);">
</td>
<td style='background-image:url(design/fr-ur.png); background-repeat:no-repeat; cursor:se-resize; vertical-align:middle;' onmousedown="startResize(document.getElementById('clickwindow'), 3);">
</td>
</tr>
</table>
</div>
<div class='title'>bekannte Rohstoffe</div><script type="text/javascript">
<!--

	// kategorie Array
	var catArray = new Array("Baustoff", "Genussgut", "Getränk", "Industriegut", "Nahrung", "Tier", "Transport", "Verbrauchsgut", "Waffe");
	catArray.sort();
	
	var classActiv = "boxfarbe4 inboxh";
	var classInactiv = "boxfarbe9 inboxd";

	// kategorie links ausgeben
	document.write("<div style=\"text-align:center; margin: 0 auto;\">");
	document.write("<span class=\"boxfarbe4 inboxh\" style=\"display:inline-block; padding:3px; margin:1px; cursor:pointer;\" onclick=\"switchVisibility(this);\">Alle</span>");
	for (var i=0; i<catArray.length; i++)
	{
		document.write("<span class=\"boxfarbe4 inboxh\" style=\"display:inline-block; padding:3px; margin:1px; cursor:pointer;\" onclick=\"switchVisibility(this);\">" + catArray[i] + "</span>");
	}
	document.write("</div>");

	// add js function for hide and show product types
	function switchVisibility(node)
	{
		//alert(node.innerHTML)
		var productType = node.innerHTML;
		var productClass = node.className;
		var rows = document.getElementById("rohstoffe").getElementsByTagName("tbody")[0].getElementsByTagName("tr");
		for (var i=1; i<=rows.length-1; i++)
		{
			if (rows[i].className == productType || (productType == 'Alle' && rows[i].className!=''))
			{
				if (productClass == classActiv)
				{
					rows[i].style.display = "none";
				}
				else
				{
					rows[i].style.display = "";
				}
			}
		}
		if (productClass == classActiv)
		{
			node.className = classInactiv;
		}
		else
		{
			node.className = classActiv;
		}

		// se color for all type navi elements, if "all" is clicked 
		if (productType == 'Alle')
		{
			var typeNaviNodes = node.parentNode.getElementsByTagName("span");
			for (var i=0; i<=typeNaviNodes.length-1; i++)
			{
				if (productClass == classActiv)
				{
					typeNaviNodes[i].className = classInactiv;
				}
				else
				{
					typeNaviNodes[i].className = classActiv;
				}
			}
		}
	}

//-->
</script><br>
<table cellspacing='1' cellpadding='0' id='rohstoffe' align='center'><tr><td class='boxfarbe4 inboxh center'><b>Link</b></td><td class='boxfarbe4 inboxh left'><a href='rohstoffelist.php?sortiert=id2'>ID</a></td><td class='boxfarbe4 inboxh left'><a href='rohstoffelist.php?sortiert=name1'>Rohstoff</a></td><td class='boxfarbe4 inboxh left'><a href='rohstoffelist.php?sortiert=typ1'>Typ</a></td><td class='boxfarbe4 inboxh left'><a href='rohstoffelist.php?sortiert=wert1'>Wert</a></td><td class='boxfarbe4 inboxh left'><a href='rohstoffelist.php?sortiert=verbrauch1'>Verbrauch</a></td><td class='boxfarbe4 inboxh left'><a href='rohstoffelist.php?sortiert=platz1'>Platzbedarf</a></td></tr><tr class='Transport'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=1'>Info</a></td><td class='boxfarbe11 inboxd right'>1</td><td class='boxfarbe11 inboxd left'>Handelskarren</td><td class='boxfarbe11 inboxd left'>Transport</td><td class='boxfarbe11 inboxd right'>4800</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>50</td></tr><tr class='Getränk'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=2'>Info</a></td><td class='boxfarbe9 inboxd right'>2</td><td class='boxfarbe9 inboxd left'>Wasser</td><td class='boxfarbe9 inboxd left'>Getränk</td><td class='boxfarbe9 inboxd right'>21</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Baustoff'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=4'>Info</a></td><td class='boxfarbe11 inboxd right'>4</td><td class='boxfarbe11 inboxd left'>Stein</td><td class='boxfarbe11 inboxd left'>Baustoff</td><td class='boxfarbe11 inboxd right'>290</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Baustoff'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=5'>Info</a></td><td class='boxfarbe9 inboxd right'>5</td><td class='boxfarbe9 inboxd left'>Eisen</td><td class='boxfarbe9 inboxd left'>Baustoff</td><td class='boxfarbe9 inboxd right'>940</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Verbrauchsgut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=6'>Info</a></td><td class='boxfarbe11 inboxd right'>6</td><td class='boxfarbe11 inboxd left'>Handelsgüter</td><td class='boxfarbe11 inboxd left'>Verbrauchsgut</td><td class='boxfarbe11 inboxd right'>300</td><td class='boxfarbe11 inboxd right'>3.33</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Nahrung'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=13'>Info</a></td><td class='boxfarbe9 inboxd right'>13</td><td class='boxfarbe9 inboxd left'>Kartoffeln</td><td class='boxfarbe9 inboxd left'>Nahrung</td><td class='boxfarbe9 inboxd right'>62</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Nahrung'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=15'>Info</a></td><td class='boxfarbe11 inboxd right'>15</td><td class='boxfarbe11 inboxd left'>Beeren</td><td class='boxfarbe11 inboxd left'>Nahrung</td><td class='boxfarbe11 inboxd right'>90</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Industriegut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=18'>Info</a></td><td class='boxfarbe9 inboxd right'>18</td><td class='boxfarbe9 inboxd left'>Getreide</td><td class='boxfarbe9 inboxd left'>Industriegut</td><td class='boxfarbe9 inboxd right'>30</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Nahrung'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=19'>Info</a></td><td class='boxfarbe11 inboxd right'>19</td><td class='boxfarbe11 inboxd left'>Datteln</td><td class='boxfarbe11 inboxd left'>Nahrung</td><td class='boxfarbe11 inboxd right'>80</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Nahrung'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=21'>Info</a></td><td class='boxfarbe9 inboxd right'>21</td><td class='boxfarbe9 inboxd left'>Reis</td><td class='boxfarbe9 inboxd left'>Nahrung</td><td class='boxfarbe9 inboxd right'>40</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Nahrung'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=22'>Info</a></td><td class='boxfarbe11 inboxd right'>22</td><td class='boxfarbe11 inboxd left'>Äpfel</td><td class='boxfarbe11 inboxd left'>Nahrung</td><td class='boxfarbe11 inboxd right'>70</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Nahrung'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=24'>Info</a></td><td class='boxfarbe9 inboxd right'>24</td><td class='boxfarbe9 inboxd left'>Mais</td><td class='boxfarbe9 inboxd left'>Nahrung</td><td class='boxfarbe9 inboxd right'>45</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Industriegut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=26'>Info</a></td><td class='boxfarbe11 inboxd right'>26</td><td class='boxfarbe11 inboxd left'>Zuckerrüben</td><td class='boxfarbe11 inboxd left'>Industriegut</td><td class='boxfarbe11 inboxd right'>100</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Nahrung'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=28'>Info</a></td><td class='boxfarbe9 inboxd right'>28</td><td class='boxfarbe9 inboxd left'>Weintrauben</td><td class='boxfarbe9 inboxd left'>Nahrung</td><td class='boxfarbe9 inboxd right'>60</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Genussgut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=29'>Info</a></td><td class='boxfarbe11 inboxd right'>29</td><td class='boxfarbe11 inboxd left'>Tabak</td><td class='boxfarbe11 inboxd left'>Genussgut</td><td class='boxfarbe11 inboxd right'>580</td><td class='boxfarbe11 inboxd right'>4.31</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Verbrauchsgut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=31'>Info</a></td><td class='boxfarbe9 inboxd right'>31</td><td class='boxfarbe9 inboxd left'>Kräuter</td><td class='boxfarbe9 inboxd left'>Verbrauchsgut</td><td class='boxfarbe9 inboxd right'>125</td><td class='boxfarbe9 inboxd right'>12</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Genussgut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=32'>Info</a></td><td class='boxfarbe11 inboxd right'>32</td><td class='boxfarbe11 inboxd left'>Hanf</td><td class='boxfarbe11 inboxd left'>Genussgut</td><td class='boxfarbe11 inboxd right'>440</td><td class='boxfarbe11 inboxd right'>5.68</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Industriegut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=36'>Info</a></td><td class='boxfarbe9 inboxd right'>36</td><td class='boxfarbe9 inboxd left'>Wolle</td><td class='boxfarbe9 inboxd left'>Industriegut</td><td class='boxfarbe9 inboxd right'>230</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Industriegut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=37'>Info</a></td><td class='boxfarbe11 inboxd right'>37</td><td class='boxfarbe11 inboxd left'>Häute</td><td class='boxfarbe11 inboxd left'>Industriegut</td><td class='boxfarbe11 inboxd right'>200</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Nahrung'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=38'>Info</a></td><td class='boxfarbe9 inboxd right'>38</td><td class='boxfarbe9 inboxd left'>Fleisch</td><td class='boxfarbe9 inboxd left'>Nahrung</td><td class='boxfarbe9 inboxd right'>100</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Verbrauchsgut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=44'>Info</a></td><td class='boxfarbe11 inboxd right'>44</td><td class='boxfarbe11 inboxd left'>Stoffe</td><td class='boxfarbe11 inboxd left'>Verbrauchsgut</td><td class='boxfarbe11 inboxd right'>480</td><td class='boxfarbe11 inboxd right'>4.16</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Verbrauchsgut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=45'>Info</a></td><td class='boxfarbe9 inboxd right'>45</td><td class='boxfarbe9 inboxd left'>Leder</td><td class='boxfarbe9 inboxd left'>Verbrauchsgut</td><td class='boxfarbe9 inboxd right'>550</td><td class='boxfarbe9 inboxd right'>3.63</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Nahrung'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=53'>Info</a></td><td class='boxfarbe11 inboxd right'>53</td><td class='boxfarbe11 inboxd left'>Notrationen</td><td class='boxfarbe11 inboxd left'>Nahrung</td><td class='boxfarbe11 inboxd right'>125</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Baustoff'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=59'>Info</a></td><td class='boxfarbe9 inboxd right'>59</td><td class='boxfarbe9 inboxd left'>Kies</td><td class='boxfarbe9 inboxd left'>Baustoff</td><td class='boxfarbe9 inboxd right'>290</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Baustoff'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=67'>Info</a></td><td class='boxfarbe11 inboxd right'>67</td><td class='boxfarbe11 inboxd left'>Bauholz</td><td class='boxfarbe11 inboxd left'>Baustoff</td><td class='boxfarbe11 inboxd right'>140</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Industriegut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=68'>Info</a></td><td class='boxfarbe9 inboxd right'>68</td><td class='boxfarbe9 inboxd left'>Edelholz</td><td class='boxfarbe9 inboxd left'>Industriegut</td><td class='boxfarbe9 inboxd right'>170</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Tier'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=78'>Info</a></td><td class='boxfarbe11 inboxd right'>78</td><td class='boxfarbe11 inboxd left'>Nuggrets</td><td class='boxfarbe11 inboxd left'>Tier</td><td class='boxfarbe11 inboxd right'>250</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Baustoff'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=79'>Info</a></td><td class='boxfarbe9 inboxd right'>79</td><td class='boxfarbe9 inboxd left'>Werkzeug</td><td class='boxfarbe9 inboxd left'>Baustoff</td><td class='boxfarbe9 inboxd right'>2400</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Baustoff'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=83'>Info</a></td><td class='boxfarbe11 inboxd right'>83</td><td class='boxfarbe11 inboxd left'>Kupfer</td><td class='boxfarbe11 inboxd left'>Baustoff</td><td class='boxfarbe11 inboxd right'>1200</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Nahrung'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=97'>Info</a></td><td class='boxfarbe9 inboxd right'>97</td><td class='boxfarbe9 inboxd left'>Fisch</td><td class='boxfarbe9 inboxd left'>Nahrung</td><td class='boxfarbe9 inboxd right'>140</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Baustoff'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=106'>Info</a></td><td class='boxfarbe11 inboxd right'>106</td><td class='boxfarbe11 inboxd left'>Seile</td><td class='boxfarbe11 inboxd left'>Baustoff</td><td class='boxfarbe11 inboxd right'>1500</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Industriegut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=119'>Info</a></td><td class='boxfarbe9 inboxd right'>119</td><td class='boxfarbe9 inboxd left'>Flachs</td><td class='boxfarbe9 inboxd left'>Industriegut</td><td class='boxfarbe9 inboxd right'>560</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Verbrauchsgut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=123'>Info</a></td><td class='boxfarbe11 inboxd right'>123</td><td class='boxfarbe11 inboxd left'>Gummi</td><td class='boxfarbe11 inboxd left'>Verbrauchsgut</td><td class='boxfarbe11 inboxd right'>650</td><td class='boxfarbe11 inboxd right'>2.3</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Nahrung'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=131'>Info</a></td><td class='boxfarbe9 inboxd right'>131</td><td class='boxfarbe9 inboxd left'>Orangen</td><td class='boxfarbe9 inboxd left'>Nahrung</td><td class='boxfarbe9 inboxd right'>62</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Nahrung'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=132'>Info</a></td><td class='boxfarbe11 inboxd right'>132</td><td class='boxfarbe11 inboxd left'>Honig</td><td class='boxfarbe11 inboxd left'>Nahrung</td><td class='boxfarbe11 inboxd right'>100</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Industriegut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=133'>Info</a></td><td class='boxfarbe9 inboxd right'>133</td><td class='boxfarbe9 inboxd left'>Wachs</td><td class='boxfarbe9 inboxd left'>Industriegut</td><td class='boxfarbe9 inboxd right'>50</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Verbrauchsgut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=134'>Info</a></td><td class='boxfarbe11 inboxd right'>134</td><td class='boxfarbe11 inboxd left'>Kerzen</td><td class='boxfarbe11 inboxd left'>Verbrauchsgut</td><td class='boxfarbe11 inboxd right'>350</td><td class='boxfarbe11 inboxd right'>5.7</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Verbrauchsgut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=135'>Info</a></td><td class='boxfarbe9 inboxd right'>135</td><td class='boxfarbe9 inboxd left'>Fell</td><td class='boxfarbe9 inboxd left'>Verbrauchsgut</td><td class='boxfarbe9 inboxd right'>305</td><td class='boxfarbe9 inboxd right'>4.9</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Tier'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=136'>Info</a></td><td class='boxfarbe11 inboxd right'>136</td><td class='boxfarbe11 inboxd left'>Wollspinnen</td><td class='boxfarbe11 inboxd left'>Tier</td><td class='boxfarbe11 inboxd right'>2750</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>15</td></tr><tr class='Waffe'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=183'>Info</a></td><td class='boxfarbe9 inboxd right'>183</td><td class='boxfarbe9 inboxd left'>Holzspeer</td><td class='boxfarbe9 inboxd left'>Waffe</td><td class='boxfarbe9 inboxd right'>1600</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Industriegut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=233'>Info</a></td><td class='boxfarbe11 inboxd right'>233</td><td class='boxfarbe11 inboxd left'>Stroh</td><td class='boxfarbe11 inboxd left'>Industriegut</td><td class='boxfarbe11 inboxd right'>75</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Industriegut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=234'>Info</a></td><td class='boxfarbe9 inboxd right'>234</td><td class='boxfarbe9 inboxd left'>Schilf</td><td class='boxfarbe9 inboxd left'>Industriegut</td><td class='boxfarbe9 inboxd right'>88</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr><tr class='Verbrauchsgut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=235'>Info</a></td><td class='boxfarbe11 inboxd right'>235</td><td class='boxfarbe11 inboxd left'>Tee</td><td class='boxfarbe11 inboxd left'>Verbrauchsgut</td><td class='boxfarbe11 inboxd right'>100</td><td class='boxfarbe11 inboxd right'>15</td><td class='boxfarbe11 inboxd right'>1</td></tr><tr class='Industriegut'><td class='boxfarbe4 inboxh  center'><a href='rohstoffevorschau.php?id=286'>Info</a></td><td class='boxfarbe9 inboxd right'>286</td><td class='boxfarbe9 inboxd left'>Rattanfasern</td><td class='boxfarbe9 inboxd left'>Industriegut</td><td class='boxfarbe9 inboxd right'>210</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd right'>1</td></tr></table></body></html></BODY></HTML>