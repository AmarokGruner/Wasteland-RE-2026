<!DOCTYPE html>
<HTML>
<HEAD>
<LINK REL='Stylesheet' HREF='./style/style1.css'>
<LINK REL='Stylesheet' HREF='./style/map.css'>
<style type="text/css">
.t1l {
	background-image:url(map/1/t1a.gif);
}
.t4l {
	background-image:url(map/1/t4a.gif);
}
.t2l {
	background-image:url(map/1/t2a.gif);
}
.t17l {
	background-image:url(map/1/t17a.gif);
}
.t1b {
	background-image:url(map/1/t1b.gif);
}
.pb {
	background-image:url(map/1/p1-b.gif);
}
.Heinerwallace {
	background-image:url(wappen.php?spieler=Heinerwallace);
}
.t18l {
	background-image:url(map/1/t18a.gif);
}
.t7l {
	background-image:url(map/1/t7a.gif);
}
.Tikefi {
	background-image:url(wappen.php?spieler=Tikefi);
}
.t20l {
	background-image:url(map/1/t20a.gif);
}
.t8l {
	background-image:url(map/1/t8a.gif);
}
.t0a {
	background-image:url(map/1/t0a.gif)
}
</style>
<LINK REL='icon' HREF='favicon.png' TYPE='image/png'>
<LINK REL='SHORTCUT ICON' HREF='favicon.ico'>
<meta http-equiv='cache-control' content='no-cache'>
<meta http-equiv='pragma' content='no-cache'>
<meta http-equiv='content-language' content='de'>
<TITLE>Verbrannte Zone 3 - Body</TITLE>
</HEAD>
<BODY lang='' class='  '><script type="text/javascript">
<!--
function openDirectHelp() {
    F1 = window.open("directhelp.php?site=karte", "helpbox", "width=600,height=400,left=150,top=100,dependent=yes,location=no,menubar=no,resizable=yes,scrollbars=yes,status=no,toolbar=no");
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
<table cellspacing='1' cellpadding='0' align='right' style='position:absolute; z-index:1000; top:0px; right:0px;'><tr><td bgcolor='#777777'><table cellspacing='1' cellpadding='0' align='right'><tr><td bgcolor='#2c2c2c' class='inboxhright'><nobr><i><a href="javascript:openDirectHelp()">Direkthilfe</a></i></nobr></td></tr></table></td></tr></table><h1 class='title'>Rebirth</h1><p class='textcenter'><a href='karte.php?vollansicht=1&maptyp=1'>ganze Karte</a> / <a href='karte.php?vollansicht=&maptyp=2'>Diplomatiekarte</a> / <a href='karte.php?maptyp=1'>Position laden</a></p><table class='vzmap' align='center' border='0' cellpadding='0' cellspacing='0'>
<tr>
<td></td>
<td><div><div>20</div></div></td>
<td><div><div>21</div></div></td>
<td><div><div>22</div></div></td>
<td><div><div>23</div></div></td>
<td><div><div>24</div></div></td>
<td><div><div>25</div></div></td>
<td><div><div>26</div></div></td>
<td></td>
</tr>
<tr><td><div><div>4</div></div></td>
<td class='t0a'><div><a href='open.php?provinz=20/4&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=20/4');"></div></a></div></td><td class='t0a'><div><a href='open.php?provinz=21/4&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=21/4');"></div></a></div></td><td class='t0a'><div><a href='open.php?provinz=22/4&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=22/4');"></div></a></div></td><td class='t0a'><div><a href='open.php?provinz=23/4&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=23/4');"></div></a></div></td><td class='t0a'><div><a href='open.php?provinz=24/4&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=24/4');"></div></a></div></td><td class='t1l'><div><a href='open.php?provinz=25/4&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=25/4');"></div></a></div></td><td class='t2l'><div><div class='Tikefi'></div><a href='open.php?provinz=26/4&ap=1' target='info'><div title='(Tikefi)' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=26/4');"></div></a></div></td><td><div><div>4</div></div></td>
</tr>
<tr><td><div><div>5</div></div></td>
<td class='t0a'><div><a href='open.php?provinz=20/5&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=20/5');"></div></a></div></td><td class='t0a'><div><a href='open.php?provinz=21/5&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=21/5');"></div></a></div></td><td class='t0a'><div><a href='open.php?provinz=22/5&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=22/5');"></div></a></div></td><td class='t0a'><div><a href='open.php?provinz=23/5&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=23/5');"></div></a></div></td><td class='t1l'><div><a href='open.php?provinz=24/5&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=24/5');"></div></a></div></td><td class='t7l'><div><div class='Tikefi'></div><a href='open.php?provinz=25/5&ap=1' target='info'><div title='(Tikefi)' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=25/5');"></div></a></div></td><td class='t20l'><div><div class='Tikefi'></div><a href='open.php?provinz=26/5&ap=1' target='info'><div title='(Tikefi)' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=26/5');"></div></a></div></td><td><div><div>5</div></div></td>
</tr>
<tr><td><div><div>6</div></div></td>
<td class='t0a'><div><a href='open.php?provinz=20/6&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=20/6');"></div></a></div></td><td class='t0a'><div><a href='open.php?provinz=21/6&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=21/6');"></div></a></div></td><td class='t0a'><div><a href='open.php?provinz=22/6&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=22/6');"></div></a></div></td><td class='t0a'><div><a href='open.php?provinz=23/6&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=23/6');"></div></a></div></td><td class='t1l'><div><a href='open.php?provinz=24/6&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=24/6');"></div></a></div></td><td class='t2l'><div><div class='Tikefi'></div><a href='open.php?provinz=25/6&ap=1' target='info'><div title='(Tikefi)' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=25/6');"></div></a></div></td><td class='t20l'><div><a href='open.php?provinz=26/6&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=26/6');"></div></a></div></td><td><div><div>6</div></div></td>
</tr>
<tr><td><div><div>7</div></div></td>
<td class='t0a'><div><a href='open.php?provinz=20/7&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=20/7');"></div></a></div></td><td class='t0a'><div><a href='open.php?provinz=21/7&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=21/7');"></div></a></div></td><td class='t0a'><div><a href='open.php?provinz=22/7&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=22/7');"></div></a></div></td><td class='t1b'><div><div class='pb'></div><div class='Heinerwallace'></div><a href='open.php?provinz=23/7&ap=1' target='info'><div title='&apos;Bunker 0064&apos;
(Heinerwallace)' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=23/7');"></div></a></div></td><td class='t7l'><div><a href='open.php?provinz=24/7&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=24/7');"></div></a></div></td><td class='t20l'><div><a href='open.php?provinz=25/7&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=25/7');"></div></a></div></td><td class='t2l'><div><div class='Tikefi'></div><a href='open.php?provinz=26/7&ap=1' target='info'><div title='(Tikefi)' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=26/7');"></div></a></div></td><td><div><div>7</div></div></td>
</tr>
<tr><td><div><div>8</div></div></td>
<td class='t0a'><div><a href='open.php?provinz=20/8&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=20/8');"></div></a></div></td><td class='t4l'><div><a href='open.php?provinz=21/8&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=21/8');"></div></a></div></td><td class='t4l'><div><a href='open.php?provinz=22/8&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=22/8');"></div></a></div></td><td class='t17l'><div><a href='open.php?provinz=23/8&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=23/8');"></div></a></div></td><td class='t17l'><div><a href='open.php?provinz=24/8&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=24/8');"></div></a></div></td><td class='t2l'><div><a href='open.php?provinz=25/8&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=25/8');"></div></a></div></td><td class='t2l'><div><a href='open.php?provinz=26/8&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=26/8');"></div></a></div></td><td><div><div>8</div></div></td>
</tr>
<tr><td><div><div>9</div></div></td>
<td class='t1l'><div><a href='open.php?provinz=20/9&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=20/9');"></div></a></div></td><td class='t1l'><div><a href='open.php?provinz=21/9&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=21/9');"></div></a></div></td><td class='t17l'><div><a href='open.php?provinz=22/9&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=22/9');"></div></a></div></td><td class='t18l'><div><a href='open.php?provinz=23/9&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=23/9');"></div></a></div></td><td class='t2l'><div><a href='open.php?provinz=24/9&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=24/9');"></div></a></div></td><td class='t2l'><div><a href='open.php?provinz=25/9&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=25/9');"></div></a></div></td><td class='t2l'><div><a href='open.php?provinz=26/9&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=26/9');"></div></a></div></td><td><div><div>9</div></div></td>
</tr>
<tr><td><div><div>10</div></div></td>
<td class='t1l'><div><a href='open.php?provinz=20/10&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=20/10');"></div></a></div></td><td class='t2l'><div><a href='open.php?provinz=21/10&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=21/10');"></div></a></div></td><td class='t2l'><div><a href='open.php?provinz=22/10&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=22/10');"></div></a></div></td><td class='t2l'><div><a href='open.php?provinz=23/10&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=23/10');"></div></a></div></td><td class='t18l'><div><a href='open.php?provinz=24/10&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=24/10');"></div></a></div></td><td class='t2l'><div><a href='open.php?provinz=25/10&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=25/10');"></div></a></div></td><td class='t8l'><div><a href='open.php?provinz=26/10&ap=1' target='info'><div title='' onmousedown="overObjectUrl('clickwindow', 'Info zu Provinz', 'mapi.php?provinz=26/10');"></div></a></div></td><td><div><div>10</div></div></td>
</tr>
<tr>
<td></td>
<td><div><div>20</div></div></td>
<td><div><div>21</div></div></td>
<td><div><div>22</div></div></td>
<td><div><div>23</div></div></td>
<td><div><div>24</div></div></td>
<td><div><div>25</div></div></td>
<td><div><div>26</div></div></td>
<td></td>
</tr>
</table>

	
	<script language='JavaScript' type='text/javascript'>


function outObject(objname) {
	document.getElementById(objname).style.display = "none";
}
function overObject(objname, witdh, heigh) {
	document.getElementById(objname).style.display = "none";
	if (witdh > 0 && height > 0){
		document.getElementById(objname + "-content").style.width = witdh + "px";
		document.getElementById(objname + "-content").style.height = height + "px";
	}
	else{
		autoSize(objname);
	}
	document.getElementById(objname).style.display = "block";
}
function overObjectData(objname, title, content, witdh, heigh) {
	document.getElementById(objname).style.display = "none";
	document.getElementById(objname + '-title').innerHTML = title;
	document.getElementById(objname + '-content').innerHTML = content;
	if (witdh > 0 && height > 0){
		document.getElementById(objname + "-content").style.width = witdh + "px";
		document.getElementById(objname + "-content").style.height = height + "px";
	}
	else{
		autoSize(objname);
	}
	document.getElementById(objname).style.display = "block";
}
function overObjectUrl(objname, title, url, witdh, height) {
	document.getElementById(objname).style.display = "none";
	document.getElementById(objname + '-title').innerHTML = title;
	document.getElementById(objname + '-content').innerHTML = "laden...";
	if (witdh > 0 && height > 0){
		document.getElementById(objname + "-content").style.width = witdh + "px";
		document.getElementById(objname + "-content").style.height = height + "px";
		callServer(objname + '-content', '', url);
	}
	else{
		callServer(objname + '-content', objname, url);
	}
	document.getElementById(objname).style.display = "block";
}
function callServer(objname, objsize, url) {
    var xmlHttp = null;
    var strHtml = "";

    try {
        // Mozilla, Opera, Safari sowie Internet Explorer (ab v7)
        xmlHttp = new XMLHttpRequest();
    }
    catch(e) {
        try {
            // MS Internet Explorer (ab v6)
            xmlHttp  = new ActiveXObject("Microsoft.XMLHTTP");
        }
        catch(e) {
            try {
                // MS Internet Explorer (ab v5)
                xmlHttp  = new ActiveXObject("Msxml2.XMLHTTP");
            }
            catch(e) {
                xmlHttp  = null;
            }
        }
    }
    if (xmlHttp) {
    	xmlHttp.onreadystatechange = function() {responseServer(xmlHttp, objname, objsize);};
    	xmlHttp.open("GET",url,true);
		xmlHttp.overrideMimeType('text/xml; charset=iso-8859-1');
   	 	xmlHttp.send(null);
    }
}
function responseServer(xmlHttp, objname, objsize) {

    if(xmlHttp.readyState == 4) {
        if(xmlHttp.status == 200) {
			document.getElementById(objname).innerHTML = xmlHttp.responseText;
			if (objsize != ""){
				autoSize(objsize);
			}
        }
    }
}
</script>
<br><table align='left'><thead><tr><td colspan=2>Legende</td></tr></thead><tr><td colspan=2>Spezielle Gebäude:</td></tr><tr><td style='background-image:url(map/1/pfh.png);width:50px;height:50px;padding:0;border:1px solid;'></td><td style='width:150px'>Flughafen</td><td style='background-image:url(map/1/pk.png);width:50px;height:50px;padding:0;border:1px solid;'></td><td style='width:150px'>Kontor</td></tr><tr><td style='background-image:url(map/1/ph1.png);width:50px;height:50px;padding:0;border:1px solid;'></td><td style='width:150px'>Anlegestelle</td><td style='background-image:url(map/1/ph2.png);width:50px;height:50px;padding:0;border:1px solid;'></td><td style='width:150px'>Hafen</td><td style='background-image:url(map/1/pr.png);width:50px;height:50px;padding:0;border:1px solid;'></td><td style='width:150px'>Regierungssitz</td></tr><tr><td style='background-image:url(map/1/f108.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Pallisadenwall</td><td style='background-image:url(map/1/f109.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Steinwall</td><td style='background-image:url(map/1/f110.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Befestigungswall</td></tr><tr><td colspan=2>Provinz:</td></tr><tr><td style='background-image:url(map/1/p1-b.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Bunker</td><td style='background-image:url(map/1/p1-r.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Verlassene Ruinen</td></tr><tr><td style='background-image:url(map/1/p1-1.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Camp</td><td style='background-image:url(map/1/p1-2.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Siedlung</td><td style='background-image:url(map/1/p1-3.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Dorf</td><td style='background-image:url(map/1/p1-4.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Ort</td></tr><tr><td style='background-image:url(map/1/p1-5.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Kleinstadt</td><td style='background-image:url(map/1/p1-6.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Stadt</td><td style='background-image:url(map/1/p1-7.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Großstadt</td><td style='background-image:url(map/1/p1-8.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Metropole</td></tr><tr><td colspan=2>Zivile Routen:</td></tr><tr><td style='background-image:url(map/1/k1-1a.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Landroute</td><td style='background-image:url(map/1/k1-2a.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Wasserroute (klein)</td><td style='background-image:url(map/1/k1-3a.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Wasserroute (groß)</td><td style='background-image:url(map/1/k1-4a.gif);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Luftroute</td></tr><tr><td style='background-image:url(map/1/kp1-1.png);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>eigene Route</td><td style='background-image:url(map/1/kp1-2-7.png);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Fremde Routen</td></tr><tr><td colspan=2>Militärische Routen:</td></tr><tr><td style='background-image:url(map/1/a1-1.png);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>eigene Armee</td><td style='background-image:url(map/1/a1-2-7.png);width:50px;height:50px;padding:0;border: 1px solid;'></td><td style='width:150px'>Fremde Armeen</td></tr></table></body>
</html>



</BODY></HTML>