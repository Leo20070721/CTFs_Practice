2025/11/13  

### 1. GFSJ0474 view_source  
打开靶机网站，
Ctrl+Shift+I打开Edge开发人员工具，
在网站源码(“元素”或者“网络>网页HTML文件”)中拿到flag。  
（若flag错误建议关闭重开靶机）  
flag: cyberpeace{d3659fd9d5bd2722f7c8088157aa94c1}  

### 2. GFSJ0475 get_post  
挂上靶机，
用URL+?{var_name}={var_value}提供GET变量，
用Hackbar打开POST方法增加POST变量，
拿到flag。  
flag: cyberpeace{06c6c9b579a2edbdfbcb33544489d3e6}  

### 3. GFSJ0487 game  
Solve1： 
直接依次输入1,2,3,4,5,6,7,8来通关游戏，
拿下flag。  
Solve2： 
在IDAPro中打开，
在函数页面Ctrl+F搜索找到main函数(main_0)，
F5反编译得到源码，
阅读后找到核心判断区域:  
![](./QQ20251116-095713.png)  
此源码已修改，
原文为xxx!=1(即任一灯泡为关闭状态就继续判断循环)。  
回到汇编界面，
Edit>Patch Program>Assemble修改汇编代码，
将该区域的jnz(!=)全部修改为jz(==)  
(即任一灯泡为开启状态就继续判断循环)  
（其他改法也可以，能够让你迅速跳出循环就行）  
![](./QQ20251116-100945.png)

然后 Edit>Patch Program>Apply patches to... 保存修改后的文件并打开，
随机输入相同数字两次，
达到跳出循环要求，拿到flag。  
flag: zsctf{T9is_tOpic_1s_v5ry_int7resting_b6t_others_are_n0t}