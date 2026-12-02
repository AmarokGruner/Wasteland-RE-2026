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
    F1 = window.open("directhelp.php?site=lager", "helpbox", "width=600,height=400,left=150,top=100,dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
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
<table cellspacing='1' cellpadding='0' align='right' style='position:absolute; z-index:1000; top:0px; right:0px;'><tr><td bgcolor='#777777'><table cellspacing='1' cellpadding='0' align='right'><tr><td bgcolor='#2c2c2c' class='inboxhright'><nobr><i><a href="javascript:openDirectHelp()">Direkthilfe</a></i></nobr></td></tr></table></td></tr></table><div class=title>Lagerhaus</div><FORM ACTION='lager.php?p1=35/19&p2=&p3=&p4=&p5=&p6=' METHOD='POST'><table cellspacing='1' cellpadding='0' align='center'><tr><td class='boxfarbe4 inboxh center' title='Favoriten Kaufen / Verkaufen'><b>K / V</b></td><td class='boxfarbe4 inboxh left'><b>Rohstoff</b></td><td class='boxfarbe4 inboxh left'><b>Typ</b></td><td class='boxfarbe4 inboxh left'><b>Dachsgrund(35/19)</b></td><td class='boxfarbe4 inboxh left' colspan='2'><b>Restrückstände</b></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_22' value='1' class='formcenter'><input type='checkbox' name='favv_22' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=22")'>Äpfel</a></td><td class='boxfarbe11 inboxd left'>Nahrung</td><td class='boxfarbe11 inboxd right'>200</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_67' value='1' class='formcenter'><input type='checkbox' name='favv_67' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=67")'>Bauholz</a></td><td class='boxfarbe9 inboxd left'>Baustoff</td><td class='boxfarbe9 inboxd right'>9</td><td class='boxfarbe9 inboxd left'>.5401837</td><td class='boxfarbe9 inboxd left'><a href='lager.php?p1=35/19&vernichten=67'>vernichten</a></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_40' value='1' class='formcenter'><input type='checkbox' name='favv_40' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=40")'>Bier</a></td><td class='boxfarbe11 inboxd left'>Genussgut</td><td class='boxfarbe11 inboxd right'>40</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_244' value='1' class='formcenter'><input type='checkbox' name='favv_244' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=244")'>Brennholz</a></td><td class='boxfarbe9 inboxd left'>Verbrauchsgut</td><td class='boxfarbe9 inboxd right hinweis9'>301</td><td class='boxfarbe9 inboxd left'>.9695117</td><td class='boxfarbe9 inboxd left'><a href='lager.php?p1=35/19&vernichten=244'>vernichten</a></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_3' value='1' class='formcenter'><input type='checkbox' name='favv_3' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=3")'>Bretter</a></td><td class='boxfarbe11 inboxd left'>Baustoff</td><td class='boxfarbe11 inboxd right'>200</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_19' value='1' class='formcenter'><input type='checkbox' name='favv_19' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=19")'>Datteln</a></td><td class='boxfarbe9 inboxd left'>Nahrung</td><td class='boxfarbe9 inboxd right hinweis1'>800</td><td class='boxfarbe9 inboxd left'>.35009190000005</td><td class='boxfarbe9 inboxd left'><a href='lager.php?p1=35/19&vernichten=19'>vernichten</a></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_68' value='1' class='formcenter'><input type='checkbox' name='favv_68' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=68")'>Edelholz</a></td><td class='boxfarbe11 inboxd left'>Industriegut</td><td class='boxfarbe11 inboxd right'>50</td><td class='boxfarbe11 inboxd left'>.1514515</td><td class='boxfarbe11 inboxd left'><a href='lager.php?p1=35/19&vernichten=68'>vernichten</a></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_5' value='1' class='formcenter'><input type='checkbox' name='favv_5' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=5")'>Eisen</a></td><td class='boxfarbe9 inboxd left'>Baustoff</td><td class='boxfarbe9 inboxd right'>8</td><td class='boxfarbe9 inboxd left'>.3282517</td><td class='boxfarbe9 inboxd left'><a href='lager.php?p1=35/19&vernichten=5'>vernichten</a></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_14' value='1' class='formcenter'><input type='checkbox' name='favv_14' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=14")'>Erdnüsse</a></td><td class='boxfarbe11 inboxd left'>Nahrung</td><td class='boxfarbe11 inboxd right'>3730</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_236' value='1' class='formcenter'><input type='checkbox' name='favv_236' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=236")'>Federkiele</a></td><td class='boxfarbe9 inboxd left'>Verbrauchsgut</td><td class='boxfarbe9 inboxd right'>149</td><td class='boxfarbe9 inboxd left'>.25468140000001</td><td class='boxfarbe9 inboxd left'><a href='lager.php?p1=35/19&vernichten=236'>vernichten</a></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_103' value='1' class='formcenter'><input type='checkbox' name='favv_103' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=103")'>Federn</a></td><td class='boxfarbe11 inboxd left'>Industriegut</td><td class='boxfarbe11 inboxd right'>7</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_97' value='1' class='formcenter'><input type='checkbox' name='favv_97' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=97")'>Fisch</a></td><td class='boxfarbe9 inboxd left'>Nahrung</td><td class='boxfarbe9 inboxd right'>1</td><td class='boxfarbe9 inboxd left'></td><td class='boxfarbe9 inboxd left'></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_119' value='1' class='formcenter'><input type='checkbox' name='favv_119' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=119")'>Flachs</a></td><td class='boxfarbe11 inboxd left'>Industriegut</td><td class='boxfarbe11 inboxd right'>140</td><td class='boxfarbe11 inboxd left'>.468333</td><td class='boxfarbe11 inboxd left'><a href='lager.php?p1=35/19&vernichten=119'>vernichten</a></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_38' value='1' class='formcenter'><input type='checkbox' name='favv_38' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=38")'>Fleisch</a></td><td class='boxfarbe9 inboxd left'>Nahrung</td><td class='boxfarbe9 inboxd right'>1</td><td class='boxfarbe9 inboxd left'></td><td class='boxfarbe9 inboxd left'></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_138' value='1' class='formcenter'><input type='checkbox' name='favv_138' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=138")'>Gewürz</a></td><td class='boxfarbe11 inboxd left'>Verbrauchsgut</td><td class='boxfarbe11 inboxd right'>525</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_1' value='1' class='formcenter'><input type='checkbox' name='favv_1' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=1")'>Handelskarren</a></td><td class='boxfarbe9 inboxd left'>Transport</td><td class='boxfarbe9 inboxd right'>5</td><td class='boxfarbe9 inboxd left'></td><td class='boxfarbe9 inboxd left'></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_32' value='1' class='formcenter'><input type='checkbox' name='favv_32' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=32")'>Hanf</a></td><td class='boxfarbe11 inboxd left'>Genussgut</td><td class='boxfarbe11 inboxd right'>40</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_37' value='1' class='formcenter'><input type='checkbox' name='favv_37' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=37")'>Häute</a></td><td class='boxfarbe9 inboxd left'>Industriegut</td><td class='boxfarbe9 inboxd right'>0</td><td class='boxfarbe9 inboxd left'>.5</td><td class='boxfarbe9 inboxd left'><a href='lager.php?p1=35/19&vernichten=37'>vernichten</a></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_8' value='1' class='formcenter'><input type='checkbox' name='favv_8' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=8")'>Heilkräuter</a></td><td class='boxfarbe11 inboxd left'>Medizin</td><td class='boxfarbe11 inboxd right'>20</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_128' value='1' class='formcenter'><input type='checkbox' name='favv_128' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=128")'>Hornschmuck</a></td><td class='boxfarbe9 inboxd left'>Verbrauchsgut</td><td class='boxfarbe9 inboxd right'>10</td><td class='boxfarbe9 inboxd left'></td><td class='boxfarbe9 inboxd left'></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_34' value='1' class='formcenter'><input type='checkbox' name='favv_34' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=34")'>Kaffee</a></td><td class='boxfarbe11 inboxd left'>Verbrauchsgut</td><td class='boxfarbe11 inboxd right'>25</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_33' value='1' class='formcenter'><input type='checkbox' name='favv_33' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=33")'>Kakao</a></td><td class='boxfarbe9 inboxd left'>Verbrauchsgut</td><td class='boxfarbe9 inboxd right'>100</td><td class='boxfarbe9 inboxd left'></td><td class='boxfarbe9 inboxd left'></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_13' value='1' class='formcenter'><input type='checkbox' name='favv_13' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=13")'>Kartoffeln</a></td><td class='boxfarbe11 inboxd left'>Nahrung</td><td class='boxfarbe11 inboxd right'>400</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_39' value='1' class='formcenter'><input type='checkbox' name='favv_39' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=39")'>Käse</a></td><td class='boxfarbe9 inboxd left'>Nahrung</td><td class='boxfarbe9 inboxd right'>50</td><td class='boxfarbe9 inboxd left'></td><td class='boxfarbe9 inboxd left'></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_77' value='1' class='formcenter'><input type='checkbox' name='favv_77' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=77")'>Keramik</a></td><td class='boxfarbe11 inboxd left'>Verbrauchsgut</td><td class='boxfarbe11 inboxd right hinweis1'>19</td><td class='boxfarbe11 inboxd left'>.0262575</td><td class='boxfarbe11 inboxd left'><a href='lager.php?p1=35/19&vernichten=77'>vernichten</a></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_134' value='1' class='formcenter'><input type='checkbox' name='favv_134' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=134")'>Kerzen</a></td><td class='boxfarbe9 inboxd left'>Verbrauchsgut</td><td class='boxfarbe9 inboxd right'>100</td><td class='boxfarbe9 inboxd left'></td><td class='boxfarbe9 inboxd left'></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_59' value='1' class='formcenter'><input type='checkbox' name='favv_59' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=59")'>Kies</a></td><td class='boxfarbe11 inboxd left'>Baustoff</td><td class='boxfarbe11 inboxd right'>25</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_17' value='1' class='formcenter'><input type='checkbox' name='favv_17' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=17")'>Kokosnuss</a></td><td class='boxfarbe9 inboxd left'>Nahrung</td><td class='boxfarbe9 inboxd right hinweis1'>200</td><td class='boxfarbe9 inboxd left'>.2897524</td><td class='boxfarbe9 inboxd left'><a href='lager.php?p1=35/19&vernichten=17'>vernichten</a></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_83' value='1' class='formcenter'><input type='checkbox' name='favv_83' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=83")'>Kupfer</a></td><td class='boxfarbe11 inboxd left'>Baustoff</td><td class='boxfarbe11 inboxd right'>7</td><td class='boxfarbe11 inboxd left'>.2030882</td><td class='boxfarbe11 inboxd left'><a href='lager.php?p1=35/19&vernichten=83'>vernichten</a></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_120' value='1' class='formcenter'><input type='checkbox' name='favv_120' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=120")'>Leinen</a></td><td class='boxfarbe9 inboxd left'>Verbrauchsgut</td><td class='boxfarbe9 inboxd right hinweis1'>138</td><td class='boxfarbe9 inboxd left'>.76791259999999</td><td class='boxfarbe9 inboxd left'><a href='lager.php?p1=35/19&vernichten=120'>vernichten</a></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_24' value='1' class='formcenter'><input type='checkbox' name='favv_24' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=24")'>Mais</a></td><td class='boxfarbe11 inboxd left'>Nahrung</td><td class='boxfarbe11 inboxd right'>400</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_100' value='1' class='formcenter'><input type='checkbox' name='favv_100' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=100")'>Möbel</a></td><td class='boxfarbe9 inboxd left'>Verbrauchsgut</td><td class='boxfarbe9 inboxd right'>10</td><td class='boxfarbe9 inboxd left'></td><td class='boxfarbe9 inboxd left'></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_131' value='1' class='formcenter'><input type='checkbox' name='favv_131' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=131")'>Orangen</a></td><td class='boxfarbe11 inboxd left'>Nahrung</td><td class='boxfarbe11 inboxd right'>80</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_98' value='1' class='formcenter'><input type='checkbox' name='favv_98' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=98")'>Papier</a></td><td class='boxfarbe9 inboxd left'>Verbrauchsgut</td><td class='boxfarbe9 inboxd right hinweis9'>99</td><td class='boxfarbe9 inboxd left'>.018726599999994</td><td class='boxfarbe9 inboxd left'><a href='lager.php?p1=35/19&vernichten=98'>vernichten</a></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_9' value='1' class='formcenter'><input type='checkbox' name='favv_9' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=9")'>Pferde</a></td><td class='boxfarbe11 inboxd left'>Tier</td><td class='boxfarbe11 inboxd right'>4</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_21' value='1' class='formcenter'><input type='checkbox' name='favv_21' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=21")'>Reis</a></td><td class='boxfarbe9 inboxd left'>Nahrung</td><td class='boxfarbe9 inboxd right'>400</td><td class='boxfarbe9 inboxd left'></td><td class='boxfarbe9 inboxd left'></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_112' value='1' class='formcenter'><input type='checkbox' name='favv_112' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=112")'>Reisschnaps</a></td><td class='boxfarbe11 inboxd left'>Genussgut</td><td class='boxfarbe11 inboxd right'>40</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_108' value='1' class='formcenter'><input type='checkbox' name='favv_108' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=108")'>Saft</a></td><td class='boxfarbe9 inboxd left'>Getränk</td><td class='boxfarbe9 inboxd right'>10</td><td class='boxfarbe9 inboxd left'></td><td class='boxfarbe9 inboxd left'></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_111' value='1' class='formcenter'><input type='checkbox' name='favv_111' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=111")'>Salz</a></td><td class='boxfarbe11 inboxd left'>Verbrauchsgut</td><td class='boxfarbe11 inboxd right'>10</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_106' value='1' class='formcenter'><input type='checkbox' name='favv_106' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=106")'>Seile</a></td><td class='boxfarbe9 inboxd left'>Baustoff</td><td class='boxfarbe9 inboxd right'>10</td><td class='boxfarbe9 inboxd left'></td><td class='boxfarbe9 inboxd left'></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_16' value='1' class='formcenter'><input type='checkbox' name='favv_16' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=16")'>Sojabohnen</a></td><td class='boxfarbe11 inboxd left'>Nahrung</td><td class='boxfarbe11 inboxd right'>30</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_4' value='1' class='formcenter'><input type='checkbox' name='favv_4' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=4")'>Stein</a></td><td class='boxfarbe9 inboxd left'>Baustoff</td><td class='boxfarbe9 inboxd right'>59</td><td class='boxfarbe9 inboxd left'>.5</td><td class='boxfarbe9 inboxd left'><a href='lager.php?p1=35/19&vernichten=4'>vernichten</a></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_233' value='1' class='formcenter'><input type='checkbox' name='favv_233' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=233")'>Stroh</a></td><td class='boxfarbe11 inboxd left'>Industriegut</td><td class='boxfarbe11 inboxd right'>187</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_29' value='1' class='formcenter'><input type='checkbox' name='favv_29' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=29")'>Tabak</a></td><td class='boxfarbe9 inboxd left'>Genussgut</td><td class='boxfarbe9 inboxd right'>20</td><td class='boxfarbe9 inboxd left'></td><td class='boxfarbe9 inboxd left'></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_235' value='1' class='formcenter'><input type='checkbox' name='favv_235' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=235")'>Tee</a></td><td class='boxfarbe11 inboxd left'>Verbrauchsgut</td><td class='boxfarbe11 inboxd right'>15</td><td class='boxfarbe11 inboxd left'></td><td class='boxfarbe11 inboxd left'></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_237' value='1' class='formcenter'><input type='checkbox' name='favv_237' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=237")'>Tinte</a></td><td class='boxfarbe9 inboxd left'>Verbrauchsgut</td><td class='boxfarbe9 inboxd right hinweis9'>149</td><td class='boxfarbe9 inboxd left'>.52808999999999</td><td class='boxfarbe9 inboxd left'><a href='lager.php?p1=35/19&vernichten=237'>vernichten</a></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_74' value='1' class='formcenter'><input type='checkbox' name='favv_74' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=74")'>Ton</a></td><td class='boxfarbe11 inboxd left'>Industriegut</td><td class='boxfarbe11 inboxd right hinweis1'>883</td><td class='boxfarbe11 inboxd left'>.47237689999997</td><td class='boxfarbe11 inboxd left'><a href='lager.php?p1=35/19&vernichten=74'>vernichten</a></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_28' value='1' class='formcenter'><input type='checkbox' name='favv_28' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=28")'>Weintrauben</a></td><td class='boxfarbe9 inboxd left'>Nahrung</td><td class='boxfarbe9 inboxd right'>1050</td><td class='boxfarbe9 inboxd left'></td><td class='boxfarbe9 inboxd left'></td></tr><tr><td class='boxfarbe11 inboxd center'><input type='checkbox' name='favk_79' value='1' class='formcenter'><input type='checkbox' name='favv_79' value='1' class='formcenter'></td><td class='boxfarbe11 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=79")'>Werkzeug</a></td><td class='boxfarbe11 inboxd left'>Baustoff</td><td class='boxfarbe11 inboxd right'>20</td><td class='boxfarbe11 inboxd left'>.024138600000001</td><td class='boxfarbe11 inboxd left'><a href='lager.php?p1=35/19&vernichten=79'>vernichten</a></td></tr><tr><td class='boxfarbe9 inboxd center'><input type='checkbox' name='favk_75' value='1' class='formcenter'><input type='checkbox' name='favv_75' value='1' class='formcenter'></td><td class='boxfarbe9 inboxd left'><a href='javascript:openHelpBox("rohstoffevorschau.php?id=75")'>Ziegel</a></td><td class='boxfarbe9 inboxd left'>Baustoff</td><td class='boxfarbe9 inboxd right'>12</td><td class='boxfarbe9 inboxd left'></td><td class='boxfarbe9 inboxd left'></td></tr></table><div class='textcenter'><select name='neuprovinz' size=1 class='formleft'><option value='keine'>keine Provinz ausgewählt</option><option value='35/19'>Dargoamarok / Dachsgrund (35/19)</option><option value='35/20'>Dargoamarok / Marderhof (35/20)</option><option value='36/22'>Dargoamarok / Weinberg (36/22)</option></select> Provinz der Liste hinzufügen<br><br><input type='submit' name='submitname' value='speichern' class='formcenter'></div></form></BODY></HTML>