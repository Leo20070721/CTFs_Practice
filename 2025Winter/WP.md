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

## ApacheNight

做的比较晚，Hint给全了已经
根据Hint2 “Alright, the search keywords are "apache" "orange", please search and dive into the blog carefully, pls.”
七根木棍+谷歌搜索关键词找到犇犇的博客
[Orange Tsai:混淆攻击：利用 Apache HTTP Server 中的隐藏语义歧义！](https://blog.orange.tw/posts/2024-08-confusion-attacks-ch/)

粗略读了一点，发现跟 `Rewrite` 过不去了，所以回来看了一下 `httpd.conf` 。
注意到 `LoadModule rewrite_module modules/mod_rewrite.so` 独立了出来，明显是出题人给的提示。
然后细读一下，发现在 `RewriteRule` 处做文章。
题目的 `RewriteRule` 为 `"^/(.+).png$" "/files/$1.png"`
直接用了博客里《1-1-1. Path Truncation》路径截断的方法
但是毕竟是粗略读的，压根没理解怎么回事，所以想当然的写了一个 `/oranges.png%2Fheli.png%3F`，发现连图片都搞不出来。

然后重新读了一下，才发现意思是
默认网址路径合法 -> Rewrite -> 文件路径发现 `?`(%3F)符号 -> `?`后的内容直接截断不要
所以构造了一个 `/flag.txt%3F.png`，这样Rewrite后就是/files/flag.txt?.png
问号及以后截断，喜提/files/flag.txt
flag{th3_4pach3,_4_gr3at_bunch_0f_lad5}

~~其实那一步构造只是有点蒙圈所以随手在/flag.txt.png中间加了个%3F然后发现竟然过了~~
