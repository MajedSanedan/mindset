@props(['link','ListName','active'=>false])


<a href="test">
<li class="menu-item {{$active? 'active': ''}}">
     <a href="{{$link}}" class="menu-link menu-toggle">
         <i class="menu-icon tf-icons bx bx-user"></i>
         <div data-i18n="Layouts">{{$ListName}}</div>
     </a>

     <ul class="menu-sub">
       {{$itemsList}}
     </ul>
 </li>

</a>