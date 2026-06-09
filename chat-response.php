<?php

$message =
strtolower($_POST['message']);

// Basic AI Responses

if(strpos($message,"hello") !== false)
{
    echo "Hello Student 👋";
}

elseif(strpos($message,"course") !== false)
{
    echo "We provide HTML, CSS, Bootstrap, JavaScript and PHP courses.";
}

elseif(strpos($message,"css") !== false)
{
    echo "CSS stands for Cascading Style Sheets. It is used to design and style web pages.";
}

elseif(strpos($message,"html") !== false)
{
    echo "HTML stands for HyperText Markup Language. It is used to create webpage structure.";
}

elseif(strpos($message,"javascript") !== false)
{
    echo "JavaScript is used to make websites interactive and dynamic.";
}

elseif(strpos($message,"php") !== false)
{
    echo "PHP is a server-side scripting language used for backend development.";
}

elseif(strpos($message,"bootstrap") !== false)
{
    echo "Bootstrap is a CSS framework used to create responsive websites quickly.";
}

elseif(strpos($message,"exam") !== false)
{
    echo "Online exams are available in your dashboard.";
}

elseif(strpos($message,"video") !== false)
{
    echo "Educational videos are available in Videos Section.";
}

elseif(strpos($message,"register") !== false)
{
    echo "You can register using Student Registration Page.";
}

elseif(strpos($message,"login") !== false)
{
    echo "Login using your email and password.";
}

elseif(strpos($message,"contact") !== false)
{
    echo "Contact Admin at admin@gmail.com";
}

else
{
    echo "Sorry 😔 I don't understand your question.";
}

?>