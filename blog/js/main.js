 const navItems = document.querySelector('.nav__items');
 const openNavBtn = document.querySelector('#open__nav-btn');
 const closeNavBtn = document.querySelector('close__nav-btn');

//open nav dropdown

 const openNav = () => {


    navItems.style.display='flex';
    openNavBtn.style.display='none';
    closeNavBtn.style.display='inline-block';

 }

 //close nav dropdown
 
 const closeNav = () => {


    navItems.style.display='none';
    openNavBtn.style.display='inline-block';
    closeNavBtn.style.display='';

 }

 openNavBtn.addEventListener('click',openNav);
 closeNavBtn.addEventListener('click',closeNav);


constsidebar = document.querySelector('aside');
constshowSidebarBtn = document.querySelector('#show__sidebar-btn');
consthideSidebarBtn = document.querySelector('#hide__sidebar-btn');
  //shows $sidebar on small device
const showSidebar = () => {
   sidebar.style.left = '0';
   showSidebarBtn.style.display = 'none';
   hideSidebarBtn.style.display = 'inline-block';
}

const hideSidebar = () => {
   sidebar.style.left = '-100%';
   showSidebarBtn.style.display = 'none';
   hideSidebarBtn.style.display = 'inline-block';
}
 showSidebarBtn.addEventListener('click', showSidebar);
 hideSidebarBtn.addEventListener('click', hideSidebar);
