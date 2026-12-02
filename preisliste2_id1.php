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
<script type="text/javascript">
    function openform(URI1,F1) {
      F1 = window.open(URI1,F1);
    }
</script>
<TITLE>Verbrannte Zone 3 - Body</TITLE>
</HEAD>
<BODY lang='' class='  ' onLoad="openform('top.php','upper')"><script type="text/javascript">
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
<div class='title'>Entwicklung Inselpreis von Handelskarren</div><table cellspacing='1' cellpadding='0' align='center'>
<tr><td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='326' width='22' title='3914'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='326' width='22' title='3917'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='326' width='22' title='3917'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='327' width='22' title='3926'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='330' width='22' title='3960'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='330' width='22' title='3960'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='333' width='22' title='3999'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='335' width='22' title='4031'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='335' width='22' title='4031'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='335' width='22' title='4031'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='335' width='22' title='4031'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='335' width='22' title='4031'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='337' width='22' title='4054'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='337' width='22' title='4054'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='337' width='22' title='4054'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='337' width='22' title='4054'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='337' width='22' title='4054'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='340' width='22' title='4082'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='340' width='22' title='4082'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='340' width='22' title='4082'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='340' width='22' title='4082'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='340' width='22' title='4082'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='343' width='22' title='4120'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='317' width='22' title='3813'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='317' width='22' title='3813'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='391' width='22' title='4692'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='344' width='22' title='4128'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='344' width='22' title='4128'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='318' width='22' title='3821'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='344' width='22' title='4128'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='344' width='22' title='4128'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='381' width='22' title='4572'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='316' width='22' title='3800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
<td style='vertical-align:bottom;text-align:center;'><img src='/design/balken2.gif' height='400' width='22' title='4800'></td>
</tr><tr><td class='textsmallcenter'>3914</td>
<td class='textsmallcenter'>3917</td>
<td class='textsmallcenter'>3917</td>
<td class='textsmallcenter'>3926</td>
<td class='textsmallcenter'>3960</td>
<td class='textsmallcenter'>3960</td>
<td class='textsmallcenter'>3999</td>
<td class='textsmallcenter'>4031</td>
<td class='textsmallcenter'>4031</td>
<td class='textsmallcenter'>4031</td>
<td class='textsmallcenter'>4031</td>
<td class='textsmallcenter'>4031</td>
<td class='textsmallcenter'>4054</td>
<td class='textsmallcenter'>4054</td>
<td class='textsmallcenter'>4054</td>
<td class='textsmallcenter'>4054</td>
<td class='textsmallcenter'>4054</td>
<td class='textsmallcenter'>4082</td>
<td class='textsmallcenter'>4082</td>
<td class='textsmallcenter'>4082</td>
<td class='textsmallcenter'>4082</td>
<td class='textsmallcenter'>4082</td>
<td class='textsmallcenter'>4120</td>
<td class='textsmallcenter'>3813</td>
<td class='textsmallcenter'>3813</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4692</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4128</td>
<td class='textsmallcenter'>4128</td>
<td class='textsmallcenter'>3821</td>
<td class='textsmallcenter'>4128</td>
<td class='textsmallcenter'>4128</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4572</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>3800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
<td class='textsmallcenter'>4800</td>
</tr><tr><td class='textsmallcenter'>-100d</td>
<td class='textsmallcenter'>-98d</td>
<td class='textsmallcenter'>-97d</td>
<td class='textsmallcenter'>-95d</td>
<td class='textsmallcenter'>-93d</td>
<td class='textsmallcenter'>-92d</td>
<td class='textsmallcenter'>-90d</td>
<td class='textsmallcenter'>-89d</td>
<td class='textsmallcenter'>-88d</td>
<td class='textsmallcenter'>-86d</td>
<td class='textsmallcenter'>-84d</td>
<td class='textsmallcenter'>-83d</td>
<td class='textsmallcenter'>-81d</td>
<td class='textsmallcenter'>-80d</td>
<td class='textsmallcenter'>-79d</td>
<td class='textsmallcenter'>-77d</td>
<td class='textsmallcenter'>-76d</td>
<td class='textsmallcenter'>-75d</td>
<td class='textsmallcenter'>-73d</td>
<td class='textsmallcenter'>-72d</td>
<td class='textsmallcenter'>-71d</td>
<td class='textsmallcenter'>-70d</td>
<td class='textsmallcenter'>-69d</td>
<td class='textsmallcenter'>-67d</td>
<td class='textsmallcenter'>-66d</td>
<td class='textsmallcenter'>-65d</td>
<td class='textsmallcenter'>-64d</td>
<td class='textsmallcenter'>-62d</td>
<td class='textsmallcenter'>-61d</td>
<td class='textsmallcenter'>-60d</td>
<td class='textsmallcenter'>-59d</td>
<td class='textsmallcenter'>-58d</td>
<td class='textsmallcenter'>-57d</td>
<td class='textsmallcenter'>-56d</td>
<td class='textsmallcenter'>-55d</td>
<td class='textsmallcenter'>-53d</td>
<td class='textsmallcenter'>-52d</td>
<td class='textsmallcenter'>-51d</td>
<td class='textsmallcenter'>-49d</td>
<td class='textsmallcenter'>-48d</td>
<td class='textsmallcenter'>-47d</td>
<td class='textsmallcenter'>-45d</td>
<td class='textsmallcenter'>-44d</td>
<td class='textsmallcenter'>-43d</td>
<td class='textsmallcenter'>-42d</td>
<td class='textsmallcenter'>-41d</td>
<td class='textsmallcenter'>-40d</td>
<td class='textsmallcenter'>-38d</td>
<td class='textsmallcenter'>-36d</td>
<td class='textsmallcenter'>-35d</td>
<td class='textsmallcenter'>-33d</td>
<td class='textsmallcenter'>-31d</td>
<td class='textsmallcenter'>-30d</td>
<td class='textsmallcenter'>-29d</td>
<td class='textsmallcenter'>-28d</td>
<td class='textsmallcenter'>-27d</td>
<td class='textsmallcenter'>-25d</td>
<td class='textsmallcenter'>-24d</td>
<td class='textsmallcenter'>-23d</td>
<td class='textsmallcenter'>-22d</td>
<td class='textsmallcenter'>-21d</td>
<td class='textsmallcenter'>-20d</td>
<td class='textsmallcenter'>-19d</td>
<td class='textsmallcenter'>-18d</td>
<td class='textsmallcenter'>-17d</td>
<td class='textsmallcenter'>-16d</td>
<td class='textsmallcenter'>-15d</td>
<td class='textsmallcenter'>-14d</td>
<td class='textsmallcenter'>-13d</td>
<td class='textsmallcenter'>-12d</td>
<td class='textsmallcenter'>-11d</td>
<td class='textsmallcenter'>-10d</td>
<td class='textsmallcenter'>-9d</td>
<td class='textsmallcenter'>-8d</td>
<td class='textsmallcenter'>-7d</td>
<td class='textsmallcenter'>-5d</td>
<td class='textsmallcenter'>-3d</td>
<td class='textsmallcenter'>-2d</td>
<td class='textsmallcenter'>-1d</td>
</tr></table><div class='textcenter'><a href='preisliste.php'>zurück zur Preisübersicht</a></div></body></html></BODY></HTML>