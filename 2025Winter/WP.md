# 前言

之前一直没写WP，现在回头看是发现忘得都差不多了qaq。
但是之前的暂时也不想补了，所以从现在开始记录吧。
OI != CTF

# Round2

## Web FriendZone

拿到附件，`tar -xJvf source.tar.xz`解压
vsc打开，观察发现
./bot/cron.sh会不断POST往服务器发flag

./friendzone/src/index.php为网页源码，其大致运行流程：
新访问页面->新session(cookie:PHPSESSID)->  
有cookie:PHPSESSID的页面->直接按存储的相应会话进行->  
Your Personal Secret:
接受POST内'secret'字段并存储->显示secret字段
Select a County:
接受GET内'county'字段->以Img显示./var/www/html/images/+\['county'\]下的所有文件，若没有文件则显示**No images available in this county.**，若目录非法则显示**Invalid county selected.**

显示county的功能没有检查路径，所以直接../慢慢找php存储session的文件夹
发现在./tmp下有一大堆sess_开头的文件，所以是我们要找的文件夹
随便挑一个session，F12改掉cookie里的PHPSESSID，然后刷新页面
喜提flag{php_file_name_leaks_can_lead_to_account_takeover}
