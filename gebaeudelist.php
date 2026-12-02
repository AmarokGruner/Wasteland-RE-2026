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
<div class='title'>bekannte Gebäude</div><script type="text/javascript">
<!--

   // kategorie Array
   var catArray = new Array("Wohnhaus", "Weg", "Vorgabe", "Tierzucht", "Start", "Speziell", "Schmiede", "Rüstungsindustrie", "Mission", "Lager", "Küste", "Industrie", "Grube", "Forschung", "Farm", "Ausbildung", "Ausbau", "Abbau");
   catArray.sort();

   var classActiv = "boxfarbe4 inboxh";
   var classInactiv = "boxfarbe9 inboxd";

   // kategorie links ausgeben
   document.write("<div style=\"text-align:center; margin: 0 auto;\">");
   document.write("<span class=\"boxfarbe4 inboxh\" style=\"display:inline-block; padding:3px; margin:1px; cursor:pointer; font-size:0.9em;\" onclick=\"switchVisibility(this);\">Alle</span>");
   for (var i=0; i<catArray.length; i++)
   {
       document.write("<span class=\"boxfarbe4 inboxh\" style=\"display:inline-block; padding:3px; margin:1px; cursor:pointer; font-size:0.9em\" onclick=\"switchVisibility(this);\">" + catArray[i] + "</span>");
   }
   document.write("</div>");

   // add js function for hide and show product types
   function switchVisibility(node)
   {
       //alert(node.innerHTML)
       var productType = node.innerHTML;
	   var productClass = node.className;
       var rows = document.getElementById("gebaeude").getElementsByTagName("tbody")[0].getElementsByTagName("tr");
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
<table cellspacing='1' cellpadding='0' id='gebaeude' align='center'><tr><td class='boxfarbe4 inboxh center'><b>Link</b></td><td class='boxfarbe4 inboxh left'><a href='gebaeudelist.php?sortiert=id1&bilder='>ID</a></td><td class='boxfarbe4 inboxh left'><a href='gebaeudelist.php?sortiert=name1&bilder='>Gebäude</a></td><td class='boxfarbe4 inboxh left'><a href='gebaeudelist.php?sortiert=kategorie1&bilder='>Kategorie</a></td><td class='boxfarbe4 inboxh left'><a href='gebaeudelist.php?sortiert=typ1&bilder='>Typ</a></td><td class='boxfarbe4 inboxh left'><a href='gebaeudelist.php?sortiert=stufen1&bilder='>Stufen</a></td><td class='boxfarbe4 inboxh left'><a href='gebaeudelist.php?sortiert=techkosten2&bilder='>Tech</a></td><td class='boxfarbe4 inboxh left'><a href='gebaeudelist.php?sortiert=baukosten1&bilder='>Baukosten</a></td><td class='boxfarbe4 inboxh left'><a href='gebaeudelist.php?sortiert=arbeiter1&bilder='>Arbeiter</a></td><td class='boxfarbe4 inboxh left'><a href='gebaeudelist.php?sortiert=wohnraum1&bilder='>Wohnraum</a></td></tr><tr class='Wohnhaus'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=173'>Info</a></td><td class='boxfarbe5 inboxh  right'>173</td><td class='boxfarbe5 inboxh  left'>Blockhaus</td><td class='boxfarbe5 inboxh  left'>Wohnhaus</td><td class='boxfarbe5 inboxh  left'>Stadt</td><td class='boxfarbe5 inboxh  right'>10</td><td class='boxfarbe5 inboxh  right'>40</td><td class='boxfarbe5 inboxh  right'>5000(2000)</td><td class='boxfarbe5 inboxh  right'>0</td><td class='boxfarbe5 inboxh  right'>12(6)</td></tr><tr class='Industrie'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=192'>Info</a></td><td class='boxfarbe4 inboxh  right'>192</td><td class='boxfarbe4 inboxh  left'>Flachswebstube</td><td class='boxfarbe4 inboxh  left'>Industrie</td><td class='boxfarbe4 inboxh  left'>Stadt</td><td class='boxfarbe4 inboxh  right'>10</td><td class='boxfarbe4 inboxh  right'>40</td><td class='boxfarbe4 inboxh  right'>5000(3000)</td><td class='boxfarbe4 inboxh  right'>16(16)</td><td class='boxfarbe4 inboxh  right'>0</td></tr><tr class='Speziell'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=172'>Info</a></td><td class='boxfarbe5 inboxh  right'>172</td><td class='boxfarbe5 inboxh  left'>Steueramt</td><td class='boxfarbe5 inboxh  left'>Speziell</td><td class='boxfarbe5 inboxh  left'>Stadt</td><td class='boxfarbe5 inboxh  right'>1</td><td class='boxfarbe5 inboxh  right'>40</td><td class='boxfarbe5 inboxh  right'>15000</td><td class='boxfarbe5 inboxh  right'>20</td><td class='boxfarbe5 inboxh  right'>0</td></tr><tr class='Industrie'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=156'>Info</a></td><td class='boxfarbe4 inboxh  right'>156</td><td class='boxfarbe4 inboxh  left'>Beisser-Werkstatt</td><td class='boxfarbe4 inboxh  left'>Industrie</td><td class='boxfarbe4 inboxh  left'>Stadt</td><td class='boxfarbe4 inboxh  right'>10</td><td class='boxfarbe4 inboxh  right'>35</td><td class='boxfarbe4 inboxh  right'>2000(2000)</td><td class='boxfarbe4 inboxh  right'>1(1)</td><td class='boxfarbe4 inboxh  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=14'>Info</a></td><td class='boxfarbe5 inboxh  right'>14</td><td class='boxfarbe5 inboxh  left'>Palmenplantage</td><td class='boxfarbe5 inboxh  left'>Farm</td><td class='boxfarbe5 inboxh  left'>Land</td><td class='boxfarbe5 inboxh  right'>1</td><td class='boxfarbe5 inboxh  right'>35</td><td class='boxfarbe5 inboxh  right'>0</td><td class='boxfarbe5 inboxh  right'>15</td><td class='boxfarbe5 inboxh  right'>0</td></tr><tr class='Grube'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=98'>Info</a></td><td class='boxfarbe4 inboxh  right'>98</td><td class='boxfarbe4 inboxh  left'>Lehmgrube</td><td class='boxfarbe4 inboxh  left'>Grube</td><td class='boxfarbe4 inboxh  left'>Land</td><td class='boxfarbe4 inboxh  right'>1</td><td class='boxfarbe4 inboxh  right'>30</td><td class='boxfarbe4 inboxh  right'>0</td><td class='boxfarbe4 inboxh  right'>8</td><td class='boxfarbe4 inboxh  right'>0</td></tr><tr class='Wohnhaus'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=174'>Info</a></td><td class='boxfarbe5 inboxh  right'>174</td><td class='boxfarbe5 inboxh  left'>Lehmhaus</td><td class='boxfarbe5 inboxh  left'>Wohnhaus</td><td class='boxfarbe5 inboxh  left'>Stadt</td><td class='boxfarbe5 inboxh  right'>10</td><td class='boxfarbe5 inboxh  right'>30</td><td class='boxfarbe5 inboxh  right'>3000(1000)</td><td class='boxfarbe5 inboxh  right'>0</td><td class='boxfarbe5 inboxh  right'>10(5)</td></tr><tr class='Industrie'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=271'>Info</a></td><td class='boxfarbe4 inboxh  right'>271</td><td class='boxfarbe4 inboxh  left'>Sägegrube</td><td class='boxfarbe4 inboxh  left'>Industrie</td><td class='boxfarbe4 inboxh  left'>Land</td><td class='boxfarbe4 inboxh  right'>1</td><td class='boxfarbe4 inboxh  right'>30</td><td class='boxfarbe4 inboxh  right'>2500</td><td class='boxfarbe4 inboxh  right'>3</td><td class='boxfarbe4 inboxh  right'>0</td></tr><tr class='Küste'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=389'>Info</a></td><td class='boxfarbe5 inboxh  right'>389</td><td class='boxfarbe5 inboxh  left'>Leuchtturm</td><td class='boxfarbe5 inboxh  left'>Küste</td><td class='boxfarbe5 inboxh  left'>Land</td><td class='boxfarbe5 inboxh  right'>1</td><td class='boxfarbe5 inboxh  right'>28</td><td class='boxfarbe5 inboxh  right'>3000</td><td class='boxfarbe5 inboxh  right'>1</td><td class='boxfarbe5 inboxh  right'>0</td></tr><tr class='Industrie'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=150'>Info</a></td><td class='boxfarbe4 inboxh  right'>150</td><td class='boxfarbe4 inboxh  left'>Hanfseilerei</td><td class='boxfarbe4 inboxh  left'>Industrie</td><td class='boxfarbe4 inboxh  left'>Stadt</td><td class='boxfarbe4 inboxh  right'>10</td><td class='boxfarbe4 inboxh  right'>25</td><td class='boxfarbe4 inboxh  right'>2000(2000)</td><td class='boxfarbe4 inboxh  right'>4(4)</td><td class='boxfarbe4 inboxh  right'>0</td></tr><tr class='Lager'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=106'>Info</a></td><td class='boxfarbe5 inboxh  right'>106</td><td class='boxfarbe5 inboxh  left'>Lagerhütte</td><td class='boxfarbe5 inboxh  left'>Lager</td><td class='boxfarbe5 inboxh  left'>Land</td><td class='boxfarbe5 inboxh  right'>1</td><td class='boxfarbe5 inboxh  right'>25</td><td class='boxfarbe5 inboxh  right'>5000</td><td class='boxfarbe5 inboxh  right'>0</td><td class='boxfarbe5 inboxh  right'>0</td></tr><tr class='Wohnhaus'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=105'>Info</a></td><td class='boxfarbe4 inboxh  right'>105</td><td class='boxfarbe4 inboxh  left'>Lehmhütte</td><td class='boxfarbe4 inboxh  left'>Wohnhaus</td><td class='boxfarbe4 inboxh  left'>Land</td><td class='boxfarbe4 inboxh  right'>1</td><td class='boxfarbe4 inboxh  right'>25</td><td class='boxfarbe4 inboxh  right'>5000</td><td class='boxfarbe4 inboxh  right'>0</td><td class='boxfarbe4 inboxh  right'>10</td></tr><tr class='Industrie'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=259'>Info</a></td><td class='boxfarbe5 inboxh  right'>259</td><td class='boxfarbe5 inboxh  left'>Papiermacher</td><td class='boxfarbe5 inboxh  left'>Industrie</td><td class='boxfarbe5 inboxh  left'>Stadt</td><td class='boxfarbe5 inboxh  right'>10</td><td class='boxfarbe5 inboxh  right'>25</td><td class='boxfarbe5 inboxh  right'>2000(2000)</td><td class='boxfarbe5 inboxh  right'>2(2)</td><td class='boxfarbe5 inboxh  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=370'>Info</a></td><td class='boxfarbe4 inboxh  right'>370</td><td class='boxfarbe4 inboxh  left'>Seidenfarm</td><td class='boxfarbe4 inboxh  left'>Farm</td><td class='boxfarbe4 inboxh  left'>Land</td><td class='boxfarbe4 inboxh  right'>1</td><td class='boxfarbe4 inboxh  right'>25</td><td class='boxfarbe4 inboxh  right'>0</td><td class='boxfarbe4 inboxh  right'>26</td><td class='boxfarbe4 inboxh  right'>0</td></tr><tr class='Industrie'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=372'>Info</a></td><td class='boxfarbe5 inboxh  right'>372</td><td class='boxfarbe5 inboxh  left'>Seidenspinnerei</td><td class='boxfarbe5 inboxh  left'>Industrie</td><td class='boxfarbe5 inboxh  left'>Stadt</td><td class='boxfarbe5 inboxh  right'>10</td><td class='boxfarbe5 inboxh  right'>25</td><td class='boxfarbe5 inboxh  right'>1000(1000)</td><td class='boxfarbe5 inboxh  right'>12(12)</td><td class='boxfarbe5 inboxh  right'>0</td></tr><tr class='Tierzucht'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=371'>Info</a></td><td class='boxfarbe4 inboxh  right'>371</td><td class='boxfarbe4 inboxh  left'>Seidenspinnerzucht</td><td class='boxfarbe4 inboxh  left'>Tierzucht</td><td class='boxfarbe4 inboxh  left'>Land</td><td class='boxfarbe4 inboxh  right'>1</td><td class='boxfarbe4 inboxh  right'>25</td><td class='boxfarbe4 inboxh  right'>1200</td><td class='boxfarbe4 inboxh  right'>7</td><td class='boxfarbe4 inboxh  right'>0</td></tr><tr class='Ausbau'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=64'>Info</a></td><td class='boxfarbe5 inboxh  right'>64</td><td class='boxfarbe5 inboxh  left'>Siedlung</td><td class='boxfarbe5 inboxh  left'>Ausbau</td><td class='boxfarbe5 inboxh  left'>Stadtausbau</td><td class='boxfarbe5 inboxh  right'>1</td><td class='boxfarbe5 inboxh  right'>25</td><td class='boxfarbe5 inboxh  right'>25000</td><td class='boxfarbe5 inboxh  right'>0</td><td class='boxfarbe5 inboxh  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=4'>Info</a></td><td class='boxfarbe4 inboxh  right'>4</td><td class='boxfarbe4 inboxh  left'>Sojafarm</td><td class='boxfarbe4 inboxh  left'>Farm</td><td class='boxfarbe4 inboxh  left'>Land</td><td class='boxfarbe4 inboxh  right'>1</td><td class='boxfarbe4 inboxh  right'>25</td><td class='boxfarbe4 inboxh  right'>0</td><td class='boxfarbe4 inboxh  right'>10</td><td class='boxfarbe4 inboxh  right'>0</td></tr><tr class='Ausbildung'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=74'>Info</a></td><td class='boxfarbe5 inboxh  right'>74</td><td class='boxfarbe5 inboxh  left'>Ausbildungscamp</td><td class='boxfarbe5 inboxh  left'>Ausbildung</td><td class='boxfarbe5 inboxh  left'>Stadt</td><td class='boxfarbe5 inboxh  right'>10</td><td class='boxfarbe5 inboxh  right'>20</td><td class='boxfarbe5 inboxh  right'>2000(4000)</td><td class='boxfarbe5 inboxh  right'>2(2)</td><td class='boxfarbe5 inboxh  right'>2(2)</td></tr><tr class='Weg'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=80'>Info</a></td><td class='boxfarbe4 inboxh  right'>80</td><td class='boxfarbe4 inboxh  left'>Kieskreuzung</td><td class='boxfarbe4 inboxh  left'>Weg</td><td class='boxfarbe4 inboxh  left'>Kreuzung</td><td class='boxfarbe4 inboxh  right'>1</td><td class='boxfarbe4 inboxh  right'>20</td><td class='boxfarbe4 inboxh  right'>1000</td><td class='boxfarbe4 inboxh  right'>0</td><td class='boxfarbe4 inboxh  right'>0</td></tr><tr class='Weg'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=79'>Info</a></td><td class='boxfarbe5 inboxh  right'>79</td><td class='boxfarbe5 inboxh  left'>Kiesweg</td><td class='boxfarbe5 inboxh  left'>Weg</td><td class='boxfarbe5 inboxh  left'>Weg</td><td class='boxfarbe5 inboxh  right'>1</td><td class='boxfarbe5 inboxh  right'>20</td><td class='boxfarbe5 inboxh  right'>5000</td><td class='boxfarbe5 inboxh  right'>0</td><td class='boxfarbe5 inboxh  right'>0</td></tr><tr class='Speziell'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=219'>Info</a></td><td class='boxfarbe4 inboxh  right'>219</td><td class='boxfarbe4 inboxh  left'>Kontor</td><td class='boxfarbe4 inboxh  left'>Speziell</td><td class='boxfarbe4 inboxh  left'>Land</td><td class='boxfarbe4 inboxh  right'>1</td><td class='boxfarbe4 inboxh  right'>20</td><td class='boxfarbe4 inboxh  right'>6000</td><td class='boxfarbe4 inboxh  right'>3</td><td class='boxfarbe4 inboxh  right'>0</td></tr><tr class='Industrie'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=100'>Info</a></td><td class='boxfarbe5 inboxh  right'>100</td><td class='boxfarbe5 inboxh  left'>Töpferei</td><td class='boxfarbe5 inboxh  left'>Industrie</td><td class='boxfarbe5 inboxh  left'>Stadt</td><td class='boxfarbe5 inboxh  right'>10</td><td class='boxfarbe5 inboxh  right'>20</td><td class='boxfarbe5 inboxh  right'>1000(4000)</td><td class='boxfarbe5 inboxh  right'>8(8)</td><td class='boxfarbe5 inboxh  right'>0</td></tr><tr class='Industrie'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=364'>Info</a></td><td class='boxfarbe4 inboxh  right'>364</td><td class='boxfarbe4 inboxh  left'>Möbelflechter</td><td class='boxfarbe4 inboxh  left'>Industrie</td><td class='boxfarbe4 inboxh  left'>Stadt</td><td class='boxfarbe4 inboxh  right'>10</td><td class='boxfarbe4 inboxh  right'>18</td><td class='boxfarbe4 inboxh  right'>500</td><td class='boxfarbe4 inboxh  right'>4(4)</td><td class='boxfarbe4 inboxh  right'>0</td></tr><tr class='Industrie'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=193'>Info</a></td><td class='boxfarbe5 inboxh  right'>193</td><td class='boxfarbe5 inboxh  left'>Flachsseilerei</td><td class='boxfarbe5 inboxh  left'>Industrie</td><td class='boxfarbe5 inboxh  left'>Stadt</td><td class='boxfarbe5 inboxh  right'>10</td><td class='boxfarbe5 inboxh  right'>15</td><td class='boxfarbe5 inboxh  right'>1000(3000)</td><td class='boxfarbe5 inboxh  right'>4(4)</td><td class='boxfarbe5 inboxh  right'>0</td></tr><tr class='Tierzucht'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=147'>Info</a></td><td class='boxfarbe4 inboxh  right'>147</td><td class='boxfarbe4 inboxh  left'>Hühnerfarm</td><td class='boxfarbe4 inboxh  left'>Tierzucht</td><td class='boxfarbe4 inboxh  left'>Land</td><td class='boxfarbe4 inboxh  right'>1</td><td class='boxfarbe4 inboxh  right'>15</td><td class='boxfarbe4 inboxh  right'>0</td><td class='boxfarbe4 inboxh  right'>3</td><td class='boxfarbe4 inboxh  right'>0</td></tr><tr class='Grube'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=97'>Info</a></td><td class='boxfarbe5 inboxh  right'>97</td><td class='boxfarbe5 inboxh  left'>Tongrube</td><td class='boxfarbe5 inboxh  left'>Grube</td><td class='boxfarbe5 inboxh  left'>Land</td><td class='boxfarbe5 inboxh  right'>1</td><td class='boxfarbe5 inboxh  right'>15</td><td class='boxfarbe5 inboxh  right'>0</td><td class='boxfarbe5 inboxh  right'>8</td><td class='boxfarbe5 inboxh  right'>0</td></tr><tr class='Tierzucht'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=27'>Info</a></td><td class='boxfarbe4 inboxh  right'>27</td><td class='boxfarbe4 inboxh  left'>Ziegenfarm</td><td class='boxfarbe4 inboxh  left'>Tierzucht</td><td class='boxfarbe4 inboxh  left'>Land</td><td class='boxfarbe4 inboxh  right'>1</td><td class='boxfarbe4 inboxh  right'>15</td><td class='boxfarbe4 inboxh  right'>0</td><td class='boxfarbe4 inboxh  right'>4</td><td class='boxfarbe4 inboxh  right'>0</td></tr><tr class='Weg'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=33'>Info</a></td><td class='boxfarbe11 inboxd  right'>33</td><td class='boxfarbe11 inboxd  left'>Brunnen</td><td class='boxfarbe11 inboxd  left'>Weg</td><td class='boxfarbe11 inboxd  left'>Kreuzung</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>10</td><td class='boxfarbe11 inboxd  right'>3000</td><td class='boxfarbe11 inboxd  right'>2</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=191'>Info</a></td><td class='boxfarbe9 inboxd  right'>191</td><td class='boxfarbe9 inboxd  left'>Flachsplantage</td><td class='boxfarbe9 inboxd  left'>Farm</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>10</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>6</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Forschung'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=390'>Info</a></td><td class='boxfarbe11 inboxd  right'>390</td><td class='boxfarbe11 inboxd  left'>Grabungsstätte</td><td class='boxfarbe11 inboxd  left'>Forschung</td><td class='boxfarbe11 inboxd  left'>Land</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>10</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>6</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=23'>Info</a></td><td class='boxfarbe9 inboxd  right'>23</td><td class='boxfarbe9 inboxd  left'>Hanfplantage</td><td class='boxfarbe9 inboxd  left'>Farm</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>10</td><td class='boxfarbe9 inboxd  right'>6000</td><td class='boxfarbe9 inboxd  right'>15</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Industrie'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=169'>Info</a></td><td class='boxfarbe11 inboxd  right'>169</td><td class='boxfarbe11 inboxd  left'>Kerzenzieherei</td><td class='boxfarbe11 inboxd  left'>Industrie</td><td class='boxfarbe11 inboxd  left'>Stadt</td><td class='boxfarbe11 inboxd  right'>10</td><td class='boxfarbe11 inboxd  right'>10</td><td class='boxfarbe11 inboxd  right'>1000(5000)</td><td class='boxfarbe11 inboxd  right'>3(3)</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Wohnhaus'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=257'>Info</a></td><td class='boxfarbe9 inboxd  right'>257</td><td class='boxfarbe9 inboxd  left'>Schilfhütte</td><td class='boxfarbe9 inboxd  left'>Wohnhaus</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>10</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>2</td></tr><tr class='Speziell'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=77'>Info</a></td><td class='boxfarbe11 inboxd  right'>77</td><td class='boxfarbe11 inboxd  left'>Schlachthaus</td><td class='boxfarbe11 inboxd  left'>Speziell</td><td class='boxfarbe11 inboxd  left'>Stadt</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>10</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>2</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Industrie'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=42'>Info</a></td><td class='boxfarbe9 inboxd  right'>42</td><td class='boxfarbe9 inboxd  left'>Webstube</td><td class='boxfarbe9 inboxd  left'>Industrie</td><td class='boxfarbe9 inboxd  left'>Stadt</td><td class='boxfarbe9 inboxd  right'>10</td><td class='boxfarbe9 inboxd  right'>10</td><td class='boxfarbe9 inboxd  right'>1000(2000)</td><td class='boxfarbe9 inboxd  right'>3(3)</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=405'>Info</a></td><td class='boxfarbe11 inboxd  right'>405</td><td class='boxfarbe11 inboxd  left'>Weingarten</td><td class='boxfarbe11 inboxd  left'>Farm</td><td class='boxfarbe11 inboxd  left'>Land</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>10</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Küste'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=195'>Info</a></td><td class='boxfarbe9 inboxd  right'>195</td><td class='boxfarbe9 inboxd  left'>Fischerhütte</td><td class='boxfarbe9 inboxd  left'>Küste</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>5</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>2</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Industrie'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=43'>Info</a></td><td class='boxfarbe11 inboxd  right'>43</td><td class='boxfarbe11 inboxd  left'>Gerberei</td><td class='boxfarbe11 inboxd  left'>Industrie</td><td class='boxfarbe11 inboxd  left'>Stadt</td><td class='boxfarbe11 inboxd  right'>10</td><td class='boxfarbe11 inboxd  right'>5</td><td class='boxfarbe11 inboxd  right'>1000(2000)</td><td class='boxfarbe11 inboxd  right'>4(4)</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Abbau'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=252'>Info</a></td><td class='boxfarbe9 inboxd  right'>252</td><td class='boxfarbe9 inboxd  left'>Jägerhütte</td><td class='boxfarbe9 inboxd  left'>Abbau</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>5</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>4</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Grube'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=78'>Info</a></td><td class='boxfarbe11 inboxd  right'>78</td><td class='boxfarbe11 inboxd  left'>Kiesgrube</td><td class='boxfarbe11 inboxd  left'>Grube</td><td class='boxfarbe11 inboxd  left'>Land</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>5</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>12</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Küste'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=256'>Info</a></td><td class='boxfarbe9 inboxd  right'>256</td><td class='boxfarbe9 inboxd  left'>Schilfbauer</td><td class='boxfarbe9 inboxd  left'>Küste</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>5</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Wohnhaus'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=62'>Info</a></td><td class='boxfarbe11 inboxd  right'>62</td><td class='boxfarbe11 inboxd  left'>Stoffzelt</td><td class='boxfarbe11 inboxd  left'>Wohnhaus</td><td class='boxfarbe11 inboxd  left'>Land</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>5</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>5</td></tr><tr class='Wohnhaus'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=258'>Info</a></td><td class='boxfarbe9 inboxd  right'>258</td><td class='boxfarbe9 inboxd  left'>Strohhütte</td><td class='boxfarbe9 inboxd  left'>Wohnhaus</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>5</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>2</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=22'>Info</a></td><td class='boxfarbe11 inboxd  right'>22</td><td class='boxfarbe11 inboxd  left'>Tabakplantage</td><td class='boxfarbe11 inboxd  left'>Farm</td><td class='boxfarbe11 inboxd  left'>Land</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>5</td><td class='boxfarbe11 inboxd  right'>5000</td><td class='boxfarbe11 inboxd  right'>15</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Tierzucht'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=28'>Info</a></td><td class='boxfarbe9 inboxd  right'>28</td><td class='boxfarbe9 inboxd  left'>Wollspinnenzucht</td><td class='boxfarbe9 inboxd  left'>Tierzucht</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>5</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>4</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Speziell'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=349'>Info</a></td><td class='boxfarbe11 inboxd  right'>349</td><td class='boxfarbe11 inboxd  left'>Glockenturm</td><td class='boxfarbe11 inboxd  left'>Speziell</td><td class='boxfarbe11 inboxd  left'>Stadt</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>2</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>2</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=202'>Info</a></td><td class='boxfarbe9 inboxd  right'>202</td><td class='boxfarbe9 inboxd  left'>Kautschukplantage</td><td class='boxfarbe9 inboxd  left'>Farm</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>2</td><td class='boxfarbe9 inboxd  right'>10000</td><td class='boxfarbe9 inboxd  right'>4</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=260'>Info</a></td><td class='boxfarbe11 inboxd  right'>260</td><td class='boxfarbe11 inboxd  left'>Teehain</td><td class='boxfarbe11 inboxd  left'>Farm</td><td class='boxfarbe11 inboxd  left'>Land</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>2</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>3</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=11'>Info</a></td><td class='boxfarbe9 inboxd  right'>11</td><td class='boxfarbe9 inboxd  left'>Apfelplantage</td><td class='boxfarbe9 inboxd  left'>Farm</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>6</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Abbau'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=93'>Info</a></td><td class='boxfarbe11 inboxd  right'>93</td><td class='boxfarbe11 inboxd  left'>Auffangbecken</td><td class='boxfarbe11 inboxd  left'>Abbau</td><td class='boxfarbe11 inboxd  left'>Land</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Start'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=1'>Info</a></td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  left'>Bunker</td><td class='boxfarbe9 inboxd  left'>Start</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>10</td><td class='boxfarbe9 inboxd  right'>100</td></tr><tr class='Ausbau'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=63'>Info</a></td><td class='boxfarbe11 inboxd  right'>63</td><td class='boxfarbe11 inboxd  left'>Camp</td><td class='boxfarbe11 inboxd  left'>Ausbau</td><td class='boxfarbe11 inboxd  left'>Stadtausbau</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=7'>Info</a></td><td class='boxfarbe9 inboxd  right'>7</td><td class='boxfarbe9 inboxd  left'>Dattelnplantage</td><td class='boxfarbe9 inboxd  left'>Farm</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>4</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Abbau'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=90'>Info</a></td><td class='boxfarbe11 inboxd  right'>90</td><td class='boxfarbe11 inboxd  left'>Edelholzfäller</td><td class='boxfarbe11 inboxd  left'>Abbau</td><td class='boxfarbe11 inboxd  left'>Land</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>6</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Weg'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=45'>Info</a></td><td class='boxfarbe9 inboxd  right'>45</td><td class='boxfarbe9 inboxd  left'>Feldweg</td><td class='boxfarbe9 inboxd  left'>Weg</td><td class='boxfarbe9 inboxd  left'>Weg</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Weg'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=46'>Info</a></td><td class='boxfarbe11 inboxd  right'>46</td><td class='boxfarbe11 inboxd  left'>Feldwegkreuzung</td><td class='boxfarbe11 inboxd  left'>Weg</td><td class='boxfarbe11 inboxd  left'>Kreuzung</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Forschung'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=71'>Info</a></td><td class='boxfarbe9 inboxd  right'>71</td><td class='boxfarbe9 inboxd  left'>Feuerstelle</td><td class='boxfarbe9 inboxd  left'>Forschung</td><td class='boxfarbe9 inboxd  left'>Stadt</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>3</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Abbau'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=15'>Info</a></td><td class='boxfarbe11 inboxd  right'>15</td><td class='boxfarbe11 inboxd  left'>Holzfäller</td><td class='boxfarbe11 inboxd  left'>Abbau</td><td class='boxfarbe11 inboxd  left'>Land</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>6</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Abbau'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=5'>Info</a></td><td class='boxfarbe9 inboxd  right'>5</td><td class='boxfarbe9 inboxd  left'>Imkerei</td><td class='boxfarbe9 inboxd  left'>Abbau</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>2</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=2'>Info</a></td><td class='boxfarbe11 inboxd  right'>2</td><td class='boxfarbe11 inboxd  left'>Kartoffelfarm</td><td class='boxfarbe11 inboxd  left'>Farm</td><td class='boxfarbe11 inboxd  left'>Land</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>10</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=29'>Info</a></td><td class='boxfarbe9 inboxd  right'>29</td><td class='boxfarbe9 inboxd  left'>kleine Getreidefarm</td><td class='boxfarbe9 inboxd  left'>Farm</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=24'>Info</a></td><td class='boxfarbe11 inboxd  right'>24</td><td class='boxfarbe11 inboxd  left'>Kräutergarten</td><td class='boxfarbe11 inboxd  left'>Farm</td><td class='boxfarbe11 inboxd  left'>Land</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>5</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Abbau'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=404'>Info</a></td><td class='boxfarbe9 inboxd  right'>404</td><td class='boxfarbe9 inboxd  left'>Küstenauffangbecken</td><td class='boxfarbe9 inboxd  left'>Abbau</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Schmiede'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=88'>Info</a></td><td class='boxfarbe11 inboxd  right'>88</td><td class='boxfarbe11 inboxd  left'>Münzerei</td><td class='boxfarbe11 inboxd  left'>Schmiede</td><td class='boxfarbe11 inboxd  left'>Stadt</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>2</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Tierzucht'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=102'>Info</a></td><td class='boxfarbe9 inboxd  right'>102</td><td class='boxfarbe9 inboxd  left'>Nuggretzucht</td><td class='boxfarbe9 inboxd  left'>Tierzucht</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>3</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=9'>Info</a></td><td class='boxfarbe11 inboxd  right'>9</td><td class='boxfarbe11 inboxd  left'>Orangenplantage</td><td class='boxfarbe11 inboxd  left'>Farm</td><td class='boxfarbe11 inboxd  left'>Land</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>10</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Farm'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=406'>Info</a></td><td class='boxfarbe9 inboxd  right'>406</td><td class='boxfarbe9 inboxd  left'>Reisfarm</td><td class='boxfarbe9 inboxd  left'>Farm</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>2</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=163'>Info</a></td><td class='boxfarbe11 inboxd  right'>163</td><td class='boxfarbe11 inboxd  left'>Ruine-Fabrik</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>15</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=162'>Info</a></td><td class='boxfarbe9 inboxd  right'>162</td><td class='boxfarbe9 inboxd  left'>Ruine-Festung</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>10</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=160'>Info</a></td><td class='boxfarbe11 inboxd  right'>160</td><td class='boxfarbe11 inboxd  left'>Ruine-Laboratorium</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>10</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=161'>Info</a></td><td class='boxfarbe9 inboxd  right'>161</td><td class='boxfarbe9 inboxd  left'>Ruine-Lageraum</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>3</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=287'>Info</a></td><td class='boxfarbe11 inboxd  right'>287</td><td class='boxfarbe11 inboxd  left'>Ruine-Markt</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>10</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=288'>Info</a></td><td class='boxfarbe9 inboxd  right'>288</td><td class='boxfarbe9 inboxd  left'>Ruine-Park</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>4</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=157'>Info</a></td><td class='boxfarbe11 inboxd  right'>157</td><td class='boxfarbe11 inboxd  left'>Ruine-Pumpstation</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>6</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=289'>Info</a></td><td class='boxfarbe9 inboxd  right'>289</td><td class='boxfarbe9 inboxd  left'>Ruine-Sandspringerlabor</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>15</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=394'>Info</a></td><td class='boxfarbe11 inboxd  right'>394</td><td class='boxfarbe11 inboxd  left'>Ruine-Sarabbrennerei</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>5</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=290'>Info</a></td><td class='boxfarbe9 inboxd  right'>290</td><td class='boxfarbe9 inboxd  left'>Ruine-Schnapsbrennerei</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>5</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=158'>Info</a></td><td class='boxfarbe11 inboxd  right'>158</td><td class='boxfarbe11 inboxd  left'>Ruine-Schutt</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>3</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=164'>Info</a></td><td class='boxfarbe9 inboxd  right'>164</td><td class='boxfarbe9 inboxd  left'>Ruine-Steingrube</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>6</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=32'>Info</a></td><td class='boxfarbe11 inboxd  right'>32</td><td class='boxfarbe11 inboxd  left'>Ruine-Tempel</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=159'>Info</a></td><td class='boxfarbe9 inboxd  right'>159</td><td class='boxfarbe9 inboxd  left'>Ruine-Wohnblock</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>75</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=395'>Info</a></td><td class='boxfarbe11 inboxd  right'>395</td><td class='boxfarbe11 inboxd  left'>Ruine-zerfallenes Sägewerk</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  left'>Vorgabe</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>8</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Abbau'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=16'>Info</a></td><td class='boxfarbe9 inboxd  right'>16</td><td class='boxfarbe9 inboxd  left'>Steinmetz</td><td class='boxfarbe9 inboxd  left'>Abbau</td><td class='boxfarbe9 inboxd  left'>Land</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>8</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Abbau'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=363'>Info</a></td><td class='boxfarbe11 inboxd  right'>363</td><td class='boxfarbe11 inboxd  left'>Tropenholzfäller</td><td class='boxfarbe11 inboxd  left'>Abbau</td><td class='boxfarbe11 inboxd  left'>Land</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>8</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Vorgabe'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=356'>Info</a></td><td class='boxfarbe9 inboxd  right'>356</td><td class='boxfarbe9 inboxd  left'>Villa</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>4</td></tr><tr class='Rüstungsindustrie'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=44'>Info</a></td><td class='boxfarbe11 inboxd  right'>44</td><td class='boxfarbe11 inboxd  left'>Waffenschnitzerei</td><td class='boxfarbe11 inboxd  left'>Rüstungsindustrie</td><td class='boxfarbe11 inboxd  left'>Stadt</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>4</td><td class='boxfarbe11 inboxd  right'>0</td></tr><tr class='Industrie'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=83'>Info</a></td><td class='boxfarbe9 inboxd  right'>83</td><td class='boxfarbe9 inboxd  left'>Werkzeugmacher</td><td class='boxfarbe9 inboxd  left'>Industrie</td><td class='boxfarbe9 inboxd  left'>Stadt</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>2</td><td class='boxfarbe9 inboxd  right'>0</td></tr><tr class='Wohnhaus'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=61'>Info</a></td><td class='boxfarbe11 inboxd  right'>61</td><td class='boxfarbe11 inboxd  left'>Zelt</td><td class='boxfarbe11 inboxd  left'>Wohnhaus</td><td class='boxfarbe11 inboxd  left'>Land</td><td class='boxfarbe11 inboxd  right'>1</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>0</td><td class='boxfarbe11 inboxd  right'>3</td></tr><tr class='Mission'><td class='boxfarbe4 inboxh center'><a href='gebaeudevorschau.php?id=355'>Info</a></td><td class='boxfarbe9 inboxd  right'>355</td><td class='boxfarbe9 inboxd  left'>{Mission}</td><td class='boxfarbe9 inboxd  left'>Mission</td><td class='boxfarbe9 inboxd  left'>Vorgabe</td><td class='boxfarbe9 inboxd  right'>1</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td><td class='boxfarbe9 inboxd  right'>0</td></tr></table></body></html></BODY></HTML>