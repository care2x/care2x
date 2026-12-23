{{* Frameset for floating menu window design *}}

<frameset rows="25,*" border="0" frameborder="0" framespacing="0">
  <frameset cols="9%,*" border="0" frameborder="0" framespacing="0">
    <frame name="STARTPAGE" {{$sStartFrameSource}} frameborder="0">
    <frame name="MENUBAR" {{$sMenuFrameSource}} scrolling=no frameborder="0">
  </frameset>
  <FRAME NAME = "CONTENTS" {{$sContentsFrameSource}} frameborder="0">
</frameset>
