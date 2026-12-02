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
<div class='title'>Handelsübersicht</div><div style='text-align:center; margin: 0 auto;'><script type="text/javascript">
<!--

	// kategorie Array
	var catArray = {"Baustoff":"B","Genussgut":"S","Getränk":"G","Industriegut":"I","Luxusgut":"L","Medizin":"M","Nahrung":"N","Tier":"F","Transport":"T","Verbrauchsgut":"V","Waffe":"W"};

	// color
	var classActiv = "boxfarbe9";
	var classInactiv = "boxfarbe4";

	// kategorie links ausgeben
	document.write("<span class=\"inboxd " + classActiv + " catBut\" onclick=\"switchVisibility(this, event);\">Alle</span>");
	
	for (key in catArray) {
		document.write("<span class=\"inboxd " + classActiv + " catBut\" onclick=\"switchVisibility(this, event);\">" + key + "</span>");
	}
	
//-->
</script>
<span class="inboxd tooltip"> ? <span class="tooltiptext">Strg gedrückt halten, für Mehrfachselektion.<br />Ein Klick auf den Rohstoffnamen setzt den Transport zurück auf null.</span></div>
<script type="text/javascript">
<!--	

	// add js function for hide and show product types
	function switchVisibility(node, event)
	{
		if (event.ctrlKey === false)
		{
			// deselect all category buttons first
			setAllButtonsInaktiv(node.parentNode.getElementsByTagName("span"));
			setAllRowsInaktiv(document.getElementById("rohstoffeTable").getElementsByTagName("tbody")[0].getElementsByTagName("tr"));
		}

		var productTypeName = node.innerHTML;
		var productType = catArray[productTypeName]; // ???

		var rows = document.getElementById("rohstoffeTable").getElementsByTagName("tbody")[0].getElementsByTagName("tr");
		for (var i=0; i<=rows.length-1; i++)
		{
			if (rows[i].classList.contains(productType) || (productTypeName == 'Alle' && rows[i].className!=''))
			{
				if (node.classList.contains(classActiv))
				{
					rows[i].style.display = "none";
				}
				else
				{
					rows[i].style.display = "";
				}
			}
		}
		// navi
		if (node.classList.contains(classActiv) && node.classList.contains("catBut"))
		{
			node.classList.add(classInactiv);
			node.classList.remove(classActiv);
		}
		else
		{
			node.classList.add(classActiv);
			node.classList.remove(classInactiv);
		}

		// set color for all type navi elements, if "all" is clicked 
		if (productTypeName == 'Alle')
		{
			var typeNaviNodes = node.parentNode.getElementsByTagName("span");
			for (var i=0; i<=typeNaviNodes.length-1; i++)
			{
				if (typeNaviNodes[i].classList.contains(classInactiv))
				{
					typeNaviNodes[i].classList.add(classActiv);
					typeNaviNodes[i].classList.remove(classInactiv);
				}
			}
		}
	}
		
	function setAllButtonsInaktiv(naviNodes)
	{
		for (var i=0; i<=naviNodes.length-1; i++)
		{
			if (naviNodes[i].classList.contains(classActiv))
			{
				naviNodes[i].classList.add(classInactiv);
				naviNodes[i].classList.remove(classActiv);
			}
		}
	}
	function setAllRowsInaktiv(rowNodes)
	{
		for (var i=0; i<=rowNodes.length-1; i++)
		{
			rowNodes[i].style.display = "none";
		}
	}
//-->
</script><br>
<table cellspacing='1' cellpadding='0' id='rohstoffeTable' width=100%><thead><tr><td class='boxfarbe4 inboxh left'>Rohstoff</td><td class='boxfarbe4 inboxh left'>Wert</td><td class='boxfarbe4 inboxh left'>billigste</td><td class='boxfarbe4 inboxh left'>grösster Verkauf</td><td class='boxfarbe4 inboxh left'>teuerste</td><td class='boxfarbe4 inboxh left'>grösster Ankauf</td></tr></thead><tbody><tr class='N'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=22'>Äpfel</a></td><td class='boxfarbe11 inboxd right'>95</td><td class='boxfarbe11 inboxd right'>934 zu 70</td><td class='boxfarbe11 inboxd right'>6500 zu 70</td><td class='boxfarbe11 inboxd right'>22303 zu 80</td><td class='boxfarbe11 inboxd right'>22303 zu 80</td></tr><tr class='B'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=67'>Bauholz</a></td><td class='boxfarbe9 inboxd right'>135</td><td class='boxfarbe9 inboxd right'>6536 zu 130</td><td class='boxfarbe9 inboxd right'>6536 zu 130</td><td class='boxfarbe9 inboxd right'>0 zu 150</td><td class='boxfarbe9 inboxd right'>4473 zu 140</td></tr><tr class='N'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=15'>Beeren</a></td><td class='boxfarbe11 inboxd right'>132</td><td class='boxfarbe11 inboxd right'>2595 zu 95</td><td class='boxfarbe11 inboxd right'>2595 zu 95</td><td class='boxfarbe11 inboxd right'>1550 zu 100</td><td class='boxfarbe11 inboxd right'>50000 zu 95</td></tr><tr class='N'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=19'>Datteln</a></td><td class='boxfarbe9 inboxd right'>121</td><td class='boxfarbe9 inboxd right'>950 zu 75</td><td class='boxfarbe9 inboxd right'>950 zu 75</td><td class='boxfarbe9 inboxd right'>470 zu 151</td><td class='boxfarbe9 inboxd right'>50000 zu 85</td></tr><tr class='I'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=68'>Edelholz</a></td><td class='boxfarbe11 inboxd right'>177</td><td class='boxfarbe11 inboxd right'>875 zu 190</td><td class='boxfarbe11 inboxd right'>875 zu 190</td><td class='boxfarbe11 inboxd right'>1001 zu 190</td><td class='boxfarbe11 inboxd right'>1001 zu 190</td></tr><tr class='B'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=5'>Eisen</a></td><td class='boxfarbe9 inboxd right'>925</td><td class='boxfarbe9 inboxd right'>2679 zu 920</td><td class='boxfarbe9 inboxd right'>3585 zu 940</td><td class='boxfarbe9 inboxd right'>20 zu 1107</td><td class='boxfarbe9 inboxd right'>45 zu 950</td></tr><tr class='V'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=135'>Fell</a></td><td class='boxfarbe11 inboxd right'>281</td><td class='boxfarbe11 inboxd right'>124 zu 330</td><td class='boxfarbe11 inboxd right'>357 zu 330</td><td class='boxfarbe11 inboxd right'>20 zu 363</td><td class='boxfarbe11 inboxd right'>1499 zu 280</td></tr><tr class='N'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=97'>Fisch</a></td><td class='boxfarbe9 inboxd right'>212</td><td class='boxfarbe9 inboxd right'>1537 zu 140</td><td class='boxfarbe9 inboxd right'>1537 zu 140</td><td class='boxfarbe9 inboxd right'>50000 zu 170</td><td class='boxfarbe9 inboxd right'>50000 zu 170</td></tr><tr class='I'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=119'>Flachs</a></td><td class='boxfarbe11 inboxd right'>560</td><td class='boxfarbe11 inboxd right'>24 zu 560</td><td class='boxfarbe11 inboxd right'>24 zu 560</td><td class='boxfarbe11 inboxd right'>0 zu 560</td><td class='boxfarbe11 inboxd right'></td></tr><tr class='N'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=38'>Fleisch</a></td><td class='boxfarbe9 inboxd right'>140</td><td class='boxfarbe9 inboxd right'>2178 zu 95</td><td class='boxfarbe9 inboxd right'>5169 zu 100</td><td class='boxfarbe9 inboxd right'>0 zu 160</td><td class='boxfarbe9 inboxd right'>48999 zu 110</td></tr><tr class='I'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=18'>Getreide</a></td><td class='boxfarbe11 inboxd right'>30</td><td class='boxfarbe11 inboxd right'>429 zu 20</td><td class='boxfarbe11 inboxd right'>6002 zu 30</td><td class='boxfarbe11 inboxd right'>0 zu 30</td><td class='boxfarbe11 inboxd right'></td></tr><tr class='V'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=123'>Gummi</a></td><td class='boxfarbe9 inboxd right'>528</td><td class='boxfarbe9 inboxd right'>142 zu 650</td><td class='boxfarbe9 inboxd right'>966 zu 650</td><td class='boxfarbe9 inboxd right'>0 zu 710</td><td class='boxfarbe9 inboxd right'>470 zu 400</td></tr><tr class='V'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=6'>Handelsgüter</a></td><td class='boxfarbe11 inboxd right'>292</td><td class='boxfarbe11 inboxd right'>379 zu 280</td><td class='boxfarbe11 inboxd right'>1046 zu 300</td><td class='boxfarbe11 inboxd right'>2 zu 300</td><td class='boxfarbe11 inboxd right'>1500 zu 270</td></tr><tr class='T'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=1'>Handelskarren</a></td><td class='boxfarbe9 inboxd right'>4915</td><td class='boxfarbe9 inboxd right'>65 zu 4800</td><td class='boxfarbe9 inboxd right'>65 zu 4800</td><td class='boxfarbe9 inboxd right'>0 zu 4800</td><td class='boxfarbe9 inboxd right'></td></tr><tr class='S'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=32'>Hanf</a></td><td class='boxfarbe11 inboxd right'>376</td><td class='boxfarbe11 inboxd right'>3158 zu 440</td><td class='boxfarbe11 inboxd right'>3158 zu 440</td><td class='boxfarbe11 inboxd right'>0 zu 520</td><td class='boxfarbe11 inboxd right'>1695 zu 386</td></tr><tr class='I'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=37'>Häute</a></td><td class='boxfarbe9 inboxd right'>192</td><td class='boxfarbe9 inboxd right'>967 zu 140</td><td class='boxfarbe9 inboxd right'>3071 zu 180</td><td class='boxfarbe9 inboxd right'>0 zu 200</td><td class='boxfarbe9 inboxd right'>4499 zu 200</td></tr><tr class='W'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=183'>Holzspeer</a></td><td class='boxfarbe11 inboxd right'>1606</td><td class='boxfarbe11 inboxd right'>12 zu 1700</td><td class='boxfarbe11 inboxd right'>12 zu 1700</td><td class='boxfarbe11 inboxd right'>0 zu 1600</td><td class='boxfarbe11 inboxd right'>100 zu 1600</td></tr><tr class='N'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=132'>Honig</a></td><td class='boxfarbe9 inboxd right'>145</td><td class='boxfarbe9 inboxd right'>2015 zu 100</td><td class='boxfarbe9 inboxd right'>3484 zu 100</td><td class='boxfarbe9 inboxd right'>122 zu 177</td><td class='boxfarbe9 inboxd right'>50000 zu 110</td></tr><tr class='N'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=13'>Kartoffeln</a></td><td class='boxfarbe11 inboxd right'>86</td><td class='boxfarbe11 inboxd right'>20 zu 60</td><td class='boxfarbe11 inboxd right'>3441 zu 65</td><td class='boxfarbe11 inboxd right'>400 zu 107</td><td class='boxfarbe11 inboxd right'>49999 zu 70</td></tr><tr class='V'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=134'>Kerzen</a></td><td class='boxfarbe9 inboxd right'>305</td><td class='boxfarbe9 inboxd right'>18 zu 322</td><td class='boxfarbe9 inboxd right'>1980 zu 350</td><td class='boxfarbe9 inboxd right'>0 zu 350</td><td class='boxfarbe9 inboxd right'>1350 zu 300</td></tr><tr class='B'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=59'>Kies</a></td><td class='boxfarbe11 inboxd right'>288</td><td class='boxfarbe11 inboxd right'>259 zu 300</td><td class='boxfarbe11 inboxd right'>1009 zu 340</td><td class='boxfarbe11 inboxd right'>0 zu 350</td><td class='boxfarbe11 inboxd right'>1021 zu 300</td></tr><tr class='V'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=31'>Kräuter</a></td><td class='boxfarbe9 inboxd right'>108</td><td class='boxfarbe9 inboxd right'>419 zu 120</td><td class='boxfarbe9 inboxd right'>4100 zu 125</td><td class='boxfarbe9 inboxd right'>100 zu 125</td><td class='boxfarbe9 inboxd right'>8036 zu 125</td></tr><tr class='B'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=83'>Kupfer</a></td><td class='boxfarbe11 inboxd right'>1100</td><td class='boxfarbe11 inboxd right'>4048 zu 1100</td><td class='boxfarbe11 inboxd right'>4048 zu 1100</td><td class='boxfarbe11 inboxd right'>0 zu 1334</td><td class='boxfarbe11 inboxd right'>9 zu 1200</td></tr><tr class='V'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=45'>Leder</a></td><td class='boxfarbe9 inboxd right'>434</td><td class='boxfarbe9 inboxd right'>34 zu 468</td><td class='boxfarbe9 inboxd right'>2640 zu 550</td><td class='boxfarbe9 inboxd right'>0 zu 550</td><td class='boxfarbe9 inboxd right'>1364 zu 400</td></tr><tr class='N'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=24'>Mais</a></td><td class='boxfarbe11 inboxd right'>40</td><td class='boxfarbe11 inboxd right'>7335 zu 40</td><td class='boxfarbe11 inboxd right'>17127 zu 45</td><td class='boxfarbe11 inboxd right'>0 zu 45</td><td class='boxfarbe11 inboxd right'>14413 zu 40</td></tr><tr class='N'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=53'>Notrationen</a></td><td class='boxfarbe9 inboxd right'>193</td><td class='boxfarbe9 inboxd right'>33 zu 125</td><td class='boxfarbe9 inboxd right'>500 zu 130</td><td class='boxfarbe9 inboxd right'>500 zu 230</td><td class='boxfarbe9 inboxd right'>50000 zu 140</td></tr><tr class='F'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=78'>Nuggrets</a></td><td class='boxfarbe11 inboxd right'>258</td><td class='boxfarbe11 inboxd right'>80 zu 260</td><td class='boxfarbe11 inboxd right'>80 zu 260</td><td class='boxfarbe11 inboxd right'>0 zu 250</td><td class='boxfarbe11 inboxd right'>20 zu 250</td></tr><tr class='N'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=131'>Orangen</a></td><td class='boxfarbe9 inboxd right'>86</td><td class='boxfarbe9 inboxd right'>1700 zu 60</td><td class='boxfarbe9 inboxd right'>3329 zu 65</td><td class='boxfarbe9 inboxd right'>0 zu 107</td><td class='boxfarbe9 inboxd right'>97999 zu 70</td></tr><tr class='I'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=286'>Rattanfasern</a></td><td class='boxfarbe11 inboxd right'>210</td><td class='boxfarbe11 inboxd right'></td><td class='boxfarbe11 inboxd right'></td><td class='boxfarbe11 inboxd right'>100 zu 210</td><td class='boxfarbe11 inboxd right'>500 zu 210</td></tr><tr class='N'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=21'>Reis</a></td><td class='boxfarbe9 inboxd right'>43</td><td class='boxfarbe9 inboxd right'>496 zu 40</td><td class='boxfarbe9 inboxd right'>24234 zu 40</td><td class='boxfarbe9 inboxd right'>69 zu 51</td><td class='boxfarbe9 inboxd right'>13000 zu 35</td></tr><tr class='I'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=234'>Schilf</a></td><td class='boxfarbe11 inboxd right'>60</td><td class='boxfarbe11 inboxd right'></td><td class='boxfarbe11 inboxd right'></td><td class='boxfarbe11 inboxd right'>100 zu 60</td><td class='boxfarbe11 inboxd right'>100 zu 60</td></tr><tr class='B'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=106'>Seile</a></td><td class='boxfarbe9 inboxd right'>1406</td><td class='boxfarbe9 inboxd right'>355 zu 1450</td><td class='boxfarbe9 inboxd right'>355 zu 1450</td><td class='boxfarbe9 inboxd right'>2 zu 1500</td><td class='boxfarbe9 inboxd right'>166 zu 1250</td></tr><tr class='B'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=4'>Stein</a></td><td class='boxfarbe11 inboxd right'>298</td><td class='boxfarbe11 inboxd right'>579 zu 290</td><td class='boxfarbe11 inboxd right'>21200 zu 290</td><td class='boxfarbe11 inboxd right'>0 zu 305</td><td class='boxfarbe11 inboxd right'>430 zu 280</td></tr><tr class='V'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=44'>Stoffe</a></td><td class='boxfarbe9 inboxd right'>376</td><td class='boxfarbe9 inboxd right'>30 zu 450</td><td class='boxfarbe9 inboxd right'>14304 zu 480</td><td class='boxfarbe9 inboxd right'>0 zu 480</td><td class='boxfarbe9 inboxd right'>852 zu 370</td></tr><tr class='I'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=233'>Stroh</a></td><td class='boxfarbe11 inboxd right'>75</td><td class='boxfarbe11 inboxd right'>150 zu 75</td><td class='boxfarbe11 inboxd right'>1010 zu 75</td><td class='boxfarbe11 inboxd right'>188 zu 75</td><td class='boxfarbe11 inboxd right'>188 zu 75</td></tr><tr class='S'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=29'>Tabak</a></td><td class='boxfarbe9 inboxd right'>471</td><td class='boxfarbe9 inboxd right'>607 zu 580</td><td class='boxfarbe9 inboxd right'>1056 zu 580</td><td class='boxfarbe9 inboxd right'>0 zu 640</td><td class='boxfarbe9 inboxd right'>1943 zu 400</td></tr><tr class='V'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=235'>Tee</a></td><td class='boxfarbe11 inboxd right'>99</td><td class='boxfarbe11 inboxd right'>449 zu 110</td><td class='boxfarbe11 inboxd right'>4010 zu 125</td><td class='boxfarbe11 inboxd right'>0 zu 124</td><td class='boxfarbe11 inboxd right'>10000 zu 100</td></tr><tr class='I'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=133'>Wachs</a></td><td class='boxfarbe9 inboxd right'>28</td><td class='boxfarbe9 inboxd right'>2724 zu 100</td><td class='boxfarbe9 inboxd right'>2724 zu 100</td><td class='boxfarbe9 inboxd right'>100 zu 50</td><td class='boxfarbe9 inboxd right'>9359 zu 21</td></tr><tr class='G'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=2'>Wasser</a></td><td class='boxfarbe11 inboxd right'>25</td><td class='boxfarbe11 inboxd right'>23123 zu 60</td><td class='boxfarbe11 inboxd right'>23123 zu 60</td><td class='boxfarbe11 inboxd right'>0 zu 25</td><td class='boxfarbe11 inboxd right'>7999 zu 20</td></tr><tr class='N'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=28'>Weintrauben</a></td><td class='boxfarbe9 inboxd right'>92</td><td class='boxfarbe9 inboxd right'>1000 zu 65</td><td class='boxfarbe9 inboxd right'>3979 zu 65</td><td class='boxfarbe9 inboxd right'>500 zu 117</td><td class='boxfarbe9 inboxd right'>50000 zu 65</td></tr><tr class='B'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=79'>Werkzeug</a></td><td class='boxfarbe11 inboxd right'>2396</td><td class='boxfarbe11 inboxd right'>355 zu 2400</td><td class='boxfarbe11 inboxd right'>2173 zu 2400</td><td class='boxfarbe11 inboxd right'>0 zu 2400</td><td class='boxfarbe11 inboxd right'>15 zu 2100</td></tr><tr class='I'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=36'>Wolle</a></td><td class='boxfarbe9 inboxd right'>230</td><td class='boxfarbe9 inboxd right'></td><td class='boxfarbe9 inboxd right'></td><td class='boxfarbe9 inboxd right'>0 zu 230</td><td class='boxfarbe9 inboxd right'></td></tr><tr class='F'><td class='boxfarbe11 inboxd left'><a href='handelsuebersicht2.php?id=136'>Wollspinnen</a></td><td class='boxfarbe11 inboxd right'>2900</td><td class='boxfarbe11 inboxd right'>27 zu 2900</td><td class='boxfarbe11 inboxd right'>27 zu 2900</td><td class='boxfarbe11 inboxd right'>0 zu 2550</td><td class='boxfarbe11 inboxd right'></td></tr><tr class='I'><td class='boxfarbe9 inboxd left'><a href='handelsuebersicht2.php?id=26'>Zuckerrüben</a></td><td class='boxfarbe9 inboxd right'>80</td><td class='boxfarbe9 inboxd right'>886 zu 80</td><td class='boxfarbe9 inboxd right'>886 zu 80</td><td class='boxfarbe9 inboxd right'>0 zu 100</td><td class='boxfarbe9 inboxd right'></td></tr></tbody></table></body></html></BODY></HTML>