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
<div class='title'>Stein Wert: 298</div><table cellspacing='1' cellpadding='0' width=100%><tr><td class='boxfarbe4 inboxh center'>Einschränkung</td><td class='boxfarbe4 inboxh right'>Verkaufspreis</td><td class='boxfarbe4 inboxh right'>Maxmenge</td><td class='boxfarbe4 inboxh left'>Provinz</td><td class='boxfarbe4 inboxh left'>Spieler</td><td></td><td class='boxfarbe4 inboxh center'>Einschränkung</td><td class='boxfarbe4 inboxh right'>Verkaufspreis</td><td class='boxfarbe4 inboxh right'>Maxmenge</td><td class='boxfarbe4 inboxh left'>Provinz</td><td class='boxfarbe4 inboxh left'>Spieler</td></tr><tr><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>290</td><td class='boxfarbe11 inboxd right'>21200</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=40&posy=24")'>Elysium(40-24)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Julius'>Julius</td><td></td><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>290</td><td class='boxfarbe11 inboxd right'>21200</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=40&posy=24")'>Elysium(40-24)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Julius'>Julius</td></tr><tr><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>290</td><td class='boxfarbe9 inboxd right'>13057</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=48&posy=14")'>Pannonisches Becken(48-14)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Oxtorner'>Oxtorner</td><td></td><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>290</td><td class='boxfarbe9 inboxd right'>13057</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=48&posy=14")'>Pannonisches Becken(48-14)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Oxtorner'>Oxtorner</td></tr><tr><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>290</td><td class='boxfarbe11 inboxd right'>1653</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=34&posy=10")'>Havelberg(34-10)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Acemcmuhl'>Acemcmuhl</td><td></td><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>350</td><td class='boxfarbe11 inboxd right'>6580</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=40&posy=11")'>Pact - House(40-11)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Pactman'>Pactman</td></tr><tr><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>290</td><td class='boxfarbe9 inboxd right'>1281</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=30&posy=21")'>Skuld(30-21)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Sral93'>Sral93</td><td></td><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>300</td><td class='boxfarbe9 inboxd right'>3549</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=16&posy=17")'>Ekevo(16-17)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Wolfgar'>Wolfgar</td></tr><tr><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>290</td><td class='boxfarbe11 inboxd right'>579</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=10&posy=22")'>Sanctum(10-22)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Myrami'>Myrami</td><td></td><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>290</td><td class='boxfarbe11 inboxd right'>1653</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=34&posy=10")'>Havelberg(34-10)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Acemcmuhl'>Acemcmuhl</td></tr><tr><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>300</td><td class='boxfarbe9 inboxd right'>3549</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=16&posy=17")'>Ekevo(16-17)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Wolfgar'>Wolfgar</td><td></td><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>290</td><td class='boxfarbe9 inboxd right'>1281</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=30&posy=21")'>Skuld(30-21)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Sral93'>Sral93</td></tr><tr><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>300</td><td class='boxfarbe11 inboxd right'>111</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=34&posy=18")'>Sandige Enklave(34-18)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Acemcmuhl'>Acemcmuhl</td><td></td><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>290</td><td class='boxfarbe11 inboxd right'>579</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=10&posy=22")'>Sanctum(10-22)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Myrami'>Myrami</td></tr><tr><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>350</td><td class='boxfarbe9 inboxd right'>6580</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=40&posy=11")'>Pact - House(40-11)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Pactman'>Pactman</td><td></td><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>300</td><td class='boxfarbe9 inboxd right'>111</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=34&posy=18")'>Sandige Enklave(34-18)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Acemcmuhl'>Acemcmuhl</td></tr><tr><td class='boxfarbe4 inboxh center'>Einschränkung</td><td class='boxfarbe4 inboxh right'>Kaufspreis</td><td class='boxfarbe4 inboxh right'>Maxmenge</td><td class='boxfarbe4 inboxh left'>Provinz</td><td class='boxfarbe4 inboxh left'>Spieler</td><td></td><td class='boxfarbe4 inboxh center'>Einschränkung</td><td class='boxfarbe4 inboxh right'>Kaufspreis</td><td class='boxfarbe4 inboxh right'>Maxmenge</td><td class='boxfarbe4 inboxh left'>Provinz</td><td class='boxfarbe4 inboxh left'>Spieler</td></tr><tr><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>305</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=16&posy=8")'>Miphoisia(16-8)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Miphois'>Miphois</td><td></td><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>280</td><td class='boxfarbe11 inboxd right'>430</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=19&posy=13")'>Utopia(19-13)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Michael'>Michael</td></tr><tr><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>300</td><td class='boxfarbe9 inboxd right'>206</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=35&posy=29")'>Konsulhölle(35-29)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Seytan%2023'>Seytan 23</td><td></td><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>300</td><td class='boxfarbe9 inboxd right'>206</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=35&posy=29")'>Konsulhölle(35-29)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Seytan%2023'>Seytan 23</td></tr><tr><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>300</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=13&posy=16")'>New Reikja(13-16)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Guanchenbob'>Guanchenbob</td><td></td><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>260</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=34&posy=10")'>Havelberg(34-10)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Acemcmuhl'>Acemcmuhl</td></tr><tr><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>300</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=16&posy=17")'>Ekevo(16-17)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Wolfgar'>Wolfgar</td><td></td><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>270</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=30&posy=21")'>Skuld(30-21)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Sral93'>Sral93</td></tr><tr><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>300</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=29&posy=12")'>Epona(29-12)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Lorban'>Lorban</td><td></td><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>270</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=34&posy=18")'>Sandige Enklave(34-18)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Acemcmuhl'>Acemcmuhl</td></tr><tr><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>300</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=31&posy=6")'>Bunker 0032(31-6)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Dorkas'>Dorkas</td><td></td><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>290</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=24&posy=23")'>Zeche Pluto(24-23)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Zaphod'>Zaphod</td></tr><tr><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>300</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=35&posy=19")'>Dachsgrund(35-19)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Dargoamarok'>Dargoamarok</td><td></td><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>290</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=35&posy=26")'>Skaidra(35-26)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Tikefi'>Tikefi</td></tr><tr><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>290</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=24&posy=23")'>Zeche Pluto(24-23)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Zaphod'>Zaphod</td><td></td><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>290</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=48&posy=14")'>Pannonisches Becken(48-14)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Oxtorner'>Oxtorner</td></tr><tr><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>290</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=35&posy=26")'>Skaidra(35-26)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Tikefi'>Tikefi</td><td></td><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>300</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=13&posy=16")'>New Reikja(13-16)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Guanchenbob'>Guanchenbob</td></tr><tr><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>290</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=48&posy=14")'>Pannonisches Becken(48-14)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Oxtorner'>Oxtorner</td><td></td><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>300</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=16&posy=17")'>Ekevo(16-17)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Wolfgar'>Wolfgar</td></tr><tr><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>280</td><td class='boxfarbe11 inboxd right'>430</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=19&posy=13")'>Utopia(19-13)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Michael'>Michael</td><td></td><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>300</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=29&posy=12")'>Epona(29-12)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Lorban'>Lorban</td></tr><tr><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>270</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=30&posy=21")'>Skuld(30-21)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Sral93'>Sral93</td><td></td><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>300</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=31&posy=6")'>Bunker 0032(31-6)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Dorkas'>Dorkas</td></tr><tr><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>270</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=34&posy=18")'>Sandige Enklave(34-18)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Acemcmuhl'>Acemcmuhl</td><td></td><td class='boxfarbe11 inboxd center'>N / F / V</td><td class='boxfarbe11 inboxd right'>300</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=35&posy=19")'>Dachsgrund(35-19)</a></td><td class='boxfarbe11 inboxd left'><a href='schreiben.php?an=Dargoamarok'>Dargoamarok</td></tr><tr><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>260</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=34&posy=10")'>Havelberg(34-10)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Acemcmuhl'>Acemcmuhl</td><td></td><td class='boxfarbe9 inboxd center'>N / F / V</td><td class='boxfarbe9 inboxd right'>305</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd left'><a href='javascript:openInfoBox("handelsinfo.php?posx=16&posy=8")'>Miphoisia(16-8)</a></td><td class='boxfarbe9 inboxd left'><a href='schreiben.php?an=Miphois'>Miphois</td></tr><tr><td class='boxfarbe6 inboxh center' colspan='11'><a href='handelsuebersicht.php'>zurück zur Handelsübersicht</a></td></tr></table></body></html></BODY></HTML>