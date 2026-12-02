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
<div class='title'>Terrainliste</div><table cellspacing='1' cellpadding='0' align='center'><tr><td class='boxfarbe4 inboxh center'><b>Link</b></td><td class='boxfarbe4 inboxh left'><a href='terrainlist.php?sortiert=id2'>ID</a></td><td class='boxfarbe4 inboxh left'><a href='terrainlist.php?sortiert=name1'>Terrain</a></td><td class='boxfarbe4 inboxh left'><b>Bild</b></td><td class='boxfarbe4 inboxh left'><a href='terrainlist.php?sortiert=startort1'>Startort</a></td><td class='boxfarbe4 inboxh left'><a href='terrainlist.php?sortiert=regen1'>Regenwahrscheinlichkeit</a></td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=1'>Info</a></td><td class='boxfarbe11 inboxd right'>1</td><td class='boxfarbe11 inboxd left'>Grasland</td><td class='center'><img src='/map/1/t1a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>JA</td><td class='boxfarbe11 inboxd right'>30%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=2'>Info</a></td><td class='boxfarbe9 inboxd right'>2</td><td class='boxfarbe9 inboxd left'>Steppe</td><td class='center'><img src='/map/1/t2a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>JA</td><td class='boxfarbe9 inboxd right'>25%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=3'>Info</a></td><td class='boxfarbe11 inboxd right'>3</td><td class='boxfarbe11 inboxd left'>Ödland(d)</td><td class='center'><img src='/map/1/t3a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>NEIN</td><td class='boxfarbe11 inboxd right'>6%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=4'>Info</a></td><td class='boxfarbe9 inboxd right'>4</td><td class='boxfarbe9 inboxd left'>Wald</td><td class='center'><img src='/map/1/t4a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>JA</td><td class='boxfarbe9 inboxd right'>45%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=5'>Info</a></td><td class='boxfarbe11 inboxd right'>5</td><td class='boxfarbe11 inboxd left'>Grasfelsland</td><td class='center'><img src='/map/1/t5a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>JA</td><td class='boxfarbe11 inboxd right'>30%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=6'>Info</a></td><td class='boxfarbe9 inboxd right'>6</td><td class='boxfarbe9 inboxd left'>Sumpfland</td><td class='center'><img src='/map/1/t6a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>JA</td><td class='boxfarbe9 inboxd right'>55%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=7'>Info</a></td><td class='boxfarbe11 inboxd right'>7</td><td class='boxfarbe11 inboxd left'>Grashügel</td><td class='center'><img src='/map/1/t7a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>JA</td><td class='boxfarbe11 inboxd right'>35%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=8'>Info</a></td><td class='boxfarbe9 inboxd right'>8</td><td class='boxfarbe9 inboxd left'>Grasgebirge</td><td class='center'><img src='/map/1/t8a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>NEIN</td><td class='boxfarbe9 inboxd right'>40%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=9'>Info</a></td><td class='boxfarbe11 inboxd right'>9</td><td class='boxfarbe11 inboxd left'>Eiswüste</td><td class='center'><img src='/map/1/t9a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>NEIN</td><td class='boxfarbe11 inboxd right'>40%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=10'>Info</a></td><td class='boxfarbe9 inboxd right'>10</td><td class='boxfarbe9 inboxd left'>Wüste</td><td class='center'><img src='/map/1/t10a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>NEIN</td><td class='boxfarbe9 inboxd right'>10%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=11'>Info</a></td><td class='boxfarbe11 inboxd right'>11</td><td class='boxfarbe11 inboxd left'>Tropensumpf</td><td class='center'><img src='/map/1/t11a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>JA</td><td class='boxfarbe11 inboxd right'>60%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=12'>Info</a></td><td class='boxfarbe9 inboxd right'>12</td><td class='boxfarbe9 inboxd left'>Dschungel(d)</td><td class='center'><img src='/map/1/t12a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>JA</td><td class='boxfarbe9 inboxd right'>50%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=13'>Info</a></td><td class='boxfarbe11 inboxd right'>13</td><td class='boxfarbe11 inboxd left'>Sanddünen</td><td class='center'><img src='/map/1/t13a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>NEIN</td><td class='boxfarbe11 inboxd right'>10%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=14'>Info</a></td><td class='boxfarbe9 inboxd right'>14</td><td class='boxfarbe9 inboxd left'>Felsgebirge</td><td class='center'><img src='/map/1/t14a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>NEIN</td><td class='boxfarbe9 inboxd right'>15%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=15'>Info</a></td><td class='boxfarbe11 inboxd right'>15</td><td class='boxfarbe11 inboxd left'>Ödhügel(d)</td><td class='center'><img src='/map/1/t15a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>NEIN</td><td class='boxfarbe11 inboxd right'>9%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=16'>Info</a></td><td class='boxfarbe9 inboxd right'>16</td><td class='boxfarbe9 inboxd left'>Ödgebirge(d)</td><td class='center'><img src='/map/1/t16a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>NEIN</td><td class='boxfarbe9 inboxd right'>20%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=17'>Info</a></td><td class='boxfarbe11 inboxd right'>17</td><td class='boxfarbe11 inboxd left'>Stepphügel</td><td class='center'><img src='/map/1/t17a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>JA</td><td class='boxfarbe11 inboxd right'>28%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=18'>Info</a></td><td class='boxfarbe9 inboxd right'>18</td><td class='boxfarbe9 inboxd left'>Steppgebirge</td><td class='center'><img src='/map/1/t18a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>NEIN</td><td class='boxfarbe9 inboxd right'>33%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=19'>Info</a></td><td class='boxfarbe11 inboxd right'>19</td><td class='boxfarbe11 inboxd left'>Ödfelsland(d)</td><td class='center'><img src='/map/1/t19a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>NEIN</td><td class='boxfarbe11 inboxd right'>6%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=20'>Info</a></td><td class='boxfarbe9 inboxd right'>20</td><td class='boxfarbe9 inboxd left'>Steppfelsland</td><td class='center'><img src='/map/1/t20a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>JA</td><td class='boxfarbe9 inboxd right'>25%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=21'>Info</a></td><td class='boxfarbe11 inboxd right'>21</td><td class='boxfarbe11 inboxd left'>Grünland</td><td class='center'><img src='/map/1/t21a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>JA</td><td class='boxfarbe11 inboxd right'>30%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=22'>Info</a></td><td class='boxfarbe9 inboxd right'>22</td><td class='boxfarbe9 inboxd left'>Savanne</td><td class='center'><img src='/map/1/t22a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>JA</td><td class='boxfarbe9 inboxd right'>25%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=23'>Info</a></td><td class='boxfarbe11 inboxd right'>23</td><td class='boxfarbe11 inboxd left'>Grünhügel</td><td class='center'><img src='/map/1/t23a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>NEIN</td><td class='boxfarbe11 inboxd right'>35%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=24'>Info</a></td><td class='boxfarbe9 inboxd right'>24</td><td class='boxfarbe9 inboxd left'>Savannenhügel</td><td class='center'><img src='/map/1/t24a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>JA</td><td class='boxfarbe9 inboxd right'>28%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=25'>Info</a></td><td class='boxfarbe11 inboxd right'>25</td><td class='boxfarbe11 inboxd left'>Grüngebirge</td><td class='center'><img src='/map/1/t25a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>NEIN</td><td class='boxfarbe11 inboxd right'>40%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=26'>Info</a></td><td class='boxfarbe9 inboxd right'>26</td><td class='boxfarbe9 inboxd left'>Savannengebirge</td><td class='center'><img src='/map/1/t26a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>NEIN</td><td class='boxfarbe9 inboxd right'>33%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=27'>Info</a></td><td class='boxfarbe11 inboxd right'>27</td><td class='boxfarbe11 inboxd left'>Grünfelsland</td><td class='center'><img src='/map/1/t27a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>JA</td><td class='boxfarbe11 inboxd right'>30%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=28'>Info</a></td><td class='boxfarbe9 inboxd right'>28</td><td class='boxfarbe9 inboxd left'>Savannenfelsland</td><td class='center'><img src='/map/1/t28a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>JA</td><td class='boxfarbe9 inboxd right'>25%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=29'>Info</a></td><td class='boxfarbe11 inboxd right'>29</td><td class='boxfarbe11 inboxd left'>Brachland(d)</td><td class='center'><img src='/map/1/t29a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>NEIN</td><td class='boxfarbe11 inboxd right'>6%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=30'>Info</a></td><td class='boxfarbe9 inboxd right'>30</td><td class='boxfarbe9 inboxd left'>Brachfelsland(d)</td><td class='center'><img src='/map/1/t30a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>NEIN</td><td class='boxfarbe9 inboxd right'>6%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=31'>Info</a></td><td class='boxfarbe11 inboxd right'>31</td><td class='boxfarbe11 inboxd left'>Brachhügel(d)</td><td class='center'><img src='/map/1/t31a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>NEIN</td><td class='boxfarbe11 inboxd right'>9%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=32'>Info</a></td><td class='boxfarbe9 inboxd right'>32</td><td class='boxfarbe9 inboxd left'>Brachgebirge(d)</td><td class='center'><img src='/map/1/t32a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>NEIN</td><td class='boxfarbe9 inboxd right'>20%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=33'>Info</a></td><td class='boxfarbe11 inboxd right'>33</td><td class='boxfarbe11 inboxd left'>Ozean</td><td class='center'><img src='/map/1/t33a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>NEIN</td><td class='boxfarbe11 inboxd right'>0%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=34'>Info</a></td><td class='boxfarbe9 inboxd right'>34</td><td class='boxfarbe9 inboxd left'>Pampa(d)</td><td class='center'><img src='/map/1/t34a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>JA</td><td class='boxfarbe9 inboxd right'>25%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=35'>Info</a></td><td class='boxfarbe11 inboxd right'>35</td><td class='boxfarbe11 inboxd left'>Weideland(d)</td><td class='center'><img src='/map/1/t35a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>JA</td><td class='boxfarbe11 inboxd right'>30%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=36'>Info</a></td><td class='boxfarbe9 inboxd right'>36</td><td class='boxfarbe9 inboxd left'>Regenwald</td><td class='center'><img src='/map/1/t36a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>JA</td><td class='boxfarbe9 inboxd right'>50%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=37'>Info</a></td><td class='boxfarbe11 inboxd right'>37</td><td class='boxfarbe11 inboxd left'>Pampagebirge(d)</td><td class='center'><img src='/map/1/t37a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>JA</td><td class='boxfarbe11 inboxd right'>33%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=38'>Info</a></td><td class='boxfarbe9 inboxd right'>38</td><td class='boxfarbe9 inboxd left'>Plateau(d)</td><td class='center'><img src='/map/1/t38a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>JA</td><td class='boxfarbe9 inboxd right'>40%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=39'>Info</a></td><td class='boxfarbe11 inboxd right'>39</td><td class='boxfarbe11 inboxd left'>Hochnebelwald(d)</td><td class='center'><img src='/map/1/t39a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>JA</td><td class='boxfarbe11 inboxd right'>40%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=40'>Info</a></td><td class='boxfarbe9 inboxd right'>40</td><td class='boxfarbe9 inboxd left'>Pampafelsland(d)</td><td class='center'><img src='/map/1/t40a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>JA</td><td class='boxfarbe9 inboxd right'>25%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=41'>Info</a></td><td class='boxfarbe11 inboxd right'>41</td><td class='boxfarbe11 inboxd left'>Weidefelsland(d)</td><td class='center'><img src='/map/1/t41a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe11 inboxd center'>JA</td><td class='boxfarbe11 inboxd right'>30%</td></tr><tr><td class='boxfarbe4 inboxh center'><a href='terrainvorschau.php?id=42'>Info</a></td><td class='boxfarbe9 inboxd right'>42</td><td class='boxfarbe9 inboxd left'>Steinwüste</td><td class='center'><img src='/map/1/t42a.gif' style='width:25px;height:25px;'></td><td class='boxfarbe9 inboxd center'>NEIN</td><td class='boxfarbe9 inboxd right'>6%</td></tr></table></body></html></BODY></HTML>