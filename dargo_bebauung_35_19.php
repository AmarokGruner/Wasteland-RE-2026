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
<BODY lang='' class='chrome blink '><script type="text/javascript">
<!--
function openDirectHelp() {
    F1 = window.open("directhelp.php?site=bebauung", "helpbox", "width=600,height=400,left=150,top=100,dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
    F1.focus();
}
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
<table cellspacing='1' cellpadding='0' align='right' style='position:absolute; z-index:1000; top:0px; right:0px;'><tr><td bgcolor='#777777'><table cellspacing='1' cellpadding='0' align='right'><tr><td bgcolor='#2c2c2c' class='inboxhright'><nobr><i><a href="javascript:openDirectHelp()">Direkthilfe</a></i></nobr></td></tr></table></td></tr></table><div class=title>Bebauung</div><table cellspacing='1' cellpadding='0' align='center'><tr><td class='boxfarbe4 inboxh left'><b>Gebäude</b></td><td class='boxfarbe4 inboxh left'><b>Dachsgrund(35/19)</b></td><td class='boxfarbe4 inboxh left'><b>Ausgeschaltete</b></td><td  class='boxfarbe4 inboxh left' colspan='2'><b>Alle Gebäude des Typs ...</b></td></tr><tr><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=74")'>Ausbildungscamp</a></td><td class='boxfarbe11 inboxd right'>1(3)</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd center'></td><td class='boxfarbe11 inboxd center'><a href='bebauung.php?p1=35/19&ausschalten=74'>ausschalten</a></td></tr><tr><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=173")'>Blockhaus</a></td><td class='boxfarbe9 inboxd right'>1(4)</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd center'></td><td class='boxfarbe9 inboxd center'></td></tr><tr><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=57")'>Bretterhaus</a></td><td class='boxfarbe11 inboxd right'>4(20)</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd center'></td><td class='boxfarbe11 inboxd center'></td></tr><tr><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=33")'>Brunnen</a></td><td class='boxfarbe9 inboxd right'>8</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd center'></td><td class='boxfarbe9 inboxd center'><a href='bebauung.php?p1=35/19&ausschalten=33'>ausschalten</a></td></tr><tr><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=1")'>Bunker</a></td><td class='boxfarbe11 inboxd right'>1</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd center'></td><td class='boxfarbe11 inboxd center'></td></tr><tr><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=7")'>Dattelnplantage</a> (Feld)</td><td class='boxfarbe9 inboxd right'>11</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd center'></td><td class='boxfarbe9 inboxd center'><a href='bebauung.php?p1=35/19&ausschalten=7'>ausschalten</a></td></tr><tr><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=45")'>Feldweg</a></td><td class='boxfarbe11 inboxd right'>220</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd center'></td><td class='boxfarbe11 inboxd center'></td></tr><tr><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=46")'>Feldwegkreuzung</a></td><td class='boxfarbe9 inboxd right'>113</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd center'></td><td class='boxfarbe9 inboxd center'></td></tr><tr><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=191")'>Flachsplantage</a> (Feld)</td><td class='boxfarbe11 inboxd right'>1</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd center'></td><td class='boxfarbe11 inboxd center'><a href='bebauung.php?p1=35/19&ausschalten=191'>ausschalten</a></td></tr><tr><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=192")'>Flachswebstube</a></td><td class='boxfarbe9 inboxd right'>1</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd center'></td><td class='boxfarbe9 inboxd center'><a href='bebauung.php?p1=35/19&ausschalten=192'>ausschalten</a></td></tr><tr><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=390")'>Grabungsstätte</a></td><td class='boxfarbe11 inboxd right'>1</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd center'></td><td class='boxfarbe11 inboxd center'><a href='bebauung.php?p1=35/19&ausschalten=390'>ausschalten</a></td></tr><tr><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=219")'>Kontor</a></td><td class='boxfarbe9 inboxd right'>1</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd center'></td><td class='boxfarbe9 inboxd center'></td></tr><tr><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=72")'>Marktplatz</a></td><td class='boxfarbe11 inboxd right'>1</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd center'></td><td class='boxfarbe11 inboxd center'><a href='bebauung.php?p1=35/19&ausschalten=72'>ausschalten</a></td></tr><tr><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=88")'>Münzerei</a></td><td class='boxfarbe9 inboxd right'>1</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd center'></td><td class='boxfarbe9 inboxd center'><a href='bebauung.php?p1=35/19&ausschalten=88'>ausschalten</a></td></tr><tr><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=14")'>Palmenplantage</a> (Feld)</td><td class='boxfarbe11 inboxd right'>5</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd center'></td><td class='boxfarbe11 inboxd center'><a href='bebauung.php?p1=35/19&ausschalten=14'>ausschalten</a></td></tr><tr><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=253")'>Regierungssitz</a></td><td class='boxfarbe9 inboxd right'>1(2)</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd center'></td><td class='boxfarbe9 inboxd center'></td></tr><tr><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=112")'>Schule</a></td><td class='boxfarbe11 inboxd right'>1</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd center'></td><td class='boxfarbe11 inboxd center'><a href='bebauung.php?p1=35/19&ausschalten=112'>ausschalten</a></td></tr><tr><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=172")'>Steueramt</a></td><td class='boxfarbe9 inboxd right'>1</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd center'></td><td class='boxfarbe9 inboxd center'><a href='bebauung.php?p1=35/19&ausschalten=172'>ausschalten</a></td></tr><tr><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=97")'>Tongrube</a></td><td class='boxfarbe11 inboxd right'>1</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd center'></td><td class='boxfarbe11 inboxd center'><a href='bebauung.php?p1=35/19&ausschalten=97'>ausschalten</a></td></tr><tr><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=100")'>Töpferei</a></td><td class='boxfarbe9 inboxd right'>1</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd center'></td><td class='boxfarbe9 inboxd center'><a href='bebauung.php?p1=35/19&ausschalten=100'>ausschalten</a></td></tr><tr><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("gebaeudevorschau.php?id=83")'>Werkzeugmacher</a></td><td class='boxfarbe11 inboxd right'>1</td><td class='boxfarbe11 inboxd right'>0</td><td class='boxfarbe11 inboxd center'></td><td class='boxfarbe11 inboxd center'><a href='bebauung.php?p1=35/19&ausschalten=83'>ausschalten</a></td></tr></table><form ACTION='bebauung.php?p1=35/19&p2=&p3=&p4=&p5=&p6=' METHOD=POST><div class='textcenter'><select name='neuprovinz' size=1 class='formleft'><option value='keine'>keine Provinz ausgewählt</option><option value='35/19'>Dargoamarok / Dachsgrund (35/19)</option><option value='35/20'>Dargoamarok / Marderhof (35/20)</option><option value='36/22'>Dargoamarok / Weinberg (36/22)</option></select> Provinz der Liste hinzufugen<br><br><input type='submit' name='submitname' value='speichern' class='formcenter'></div></form></BODY></HTML>