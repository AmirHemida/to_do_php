<?php 
function checkpass($password){
    $tags=0;
    $chars=0;
    for ($i=0; $i<strlen($password);$i++)
    {
        if ($password[$i]==' '||$password[$i]=='<'||$password[$i]=='>')
        {
            $tags++; 
            break;
        }
        if (ord($password[$i])>=63&&ord($password[$i])<=126)
        {
            $chars++;
        }
    }
    if ($tags!=0)
    {
        return "Mustn`t Use Space and < and > in Password";
    }
    if ($chars==0)
    {
        return "Must Use Chars in Password";
    }
}

?>