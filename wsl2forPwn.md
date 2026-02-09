## 〇.前言

1. 本文的目标是能用就行，不对其他问题做任何保证
2. 跟下载有关的如果怕慢/错误可以挂一下~~七根木棍~~梯子，但**不建议**开全局模式
3. 以下操作基于我的系统环境(包括宿主机与子系统[Ubuntu  24.04 LTS])
4. wsl子系统信息(uname -a)：Linux Y9P2025-5080 6.6.87.2-microsoft-standard-WSL2 #1 SMP PREEMPT_DYNAMIC Thu Jun  5 18:30:46 UTC 2025 x86_64 x86_64 x86_64 GNU/Linux

Leo0721   2025/12/11

## 一. 系统信息收集

cmd/powershell : `systeminfo`

* OS 名称:            Microsoft Windows 11 家庭中文版
* 系统类型:          x64-based PC
* 系统制造商:      LENOVO
* 系统型号:          83F5
* 处理器:              安装了 1 个处理器。
  [01]: Intel64 Family 6 Model 198 Stepping 2 GenuineIntel ~2700 Mhz
* BIOS 版本:        LENOVO Q7CN37WW, 2025/4/30
* ......
* Hyper-V 要求: 已检测到虚拟机监控程序。将不显示 Hyper-V 所需的功能。
  (我有装VMware)

## 二. 启动Hyper-V服务

### 1.启动虚拟化硬件支持

首先重启，在右下角有蓝色"Lenovo"标志时按F2进入BIOS，找到"Intel vt-d"(实际随个人处理器不定)，确保打开/Enabled

保存BIOS信息并重启

### 2.启动Hyper-V与wsl服务

#### 获取Hyper-V

由于我是家庭版Windows，所以默认缺少Hyper-V相关服务，需要手动获取

新建一个.cmd，将以下内容复制粘贴进去，以管理员身份运行

```.cmd
pushd "%~dp0"
dir /b %SystemRoot%\servicing\Packages\*Hyper-V*.mum >hyper-v.txt
for /f %%i in ('findstr /i . hyper-v.txt 2^>nul') do dism /online /norestart /add-package:"%SystemRoot%\servicing\Packages\%%i"
del hyper-v.txt
Dism /online /enable-feature /featurename:Microsoft-Hyper-V-All /LimitAccess /ALL
```

#### 启动Hyper-V和wsl服务

控制面板>所有控制面板项>程序和功能>🛡️启用或关闭Windows功能

找到Hyper-V，勾选；找到"适用于Linux的Windows子服务"，勾选

重启电脑

## 三.在wsl中安装Linux发行版

打开powershell :

`wsl --update` 更新wsl

`wsl --set-default-version 2` 设置wsl默认版本为2

`wsl -l -v` 或 `wsl --list --verbose` 查看已安装的Linux发行版

wsl刚安装时自带Ubuntu 24.04 LTS(我直接用了)，也可以安装其他版本

`wsl --list --online` 在线获取可安装Linux版本

`wsl --install -d <Linux version name>` 安装指定的Linux发行版

`Create a default Unix user account:` Linux账户名

`New password:` `Retype new password:` 输入并重复密码，输入密码时不会显示任何东西

`wsl --set-default <Linux version name>` 设置默认启动的发行版

`wsl --unregister <Linux version name>` 卸载指定的Linux发行版

## 四.wsl启动与关闭

打开powershell :

`wsl` 启动默认子系统 / `wsl -d <Linux version name>` 启动指定子系统

wsl Linux环境下按 `Ctrl + D` 可暂退子系统，`sudo shutdown now` 可关闭子系统

Windows powershell环境下 `wsl --shutdown` 关闭所有正在运行的wsl实例, `wsl --terminate <Linux version name>` 关闭指定子系统

## 五.初步配置wsl

### 1.配置wsl网络环境

我选择了mirrored镜像网络模式，wsl和宿主机共享同一个网络环境

打开 `C:\Users\<你的用户名>` ，新建一个文本文档，改名为 `.wslconfig`

右键编辑，复制粘贴进去以下内容

```
[wsl2]
networkingMode=mirrored # 启用镜像网络模式
dnsTunneling=true # 开启 DNS 隧道
firewall=true # 启用 Windows 防火墙规则
autoProxy=true # 自动同步代理
```

后续进行git clone时，若出现类似以下错误，请关闭watt toolkit或者打开梯子

```
fatal: unable to access 'https://github.com/': server certificate verification failed. CAfile: none CRLfile: none
```

## 六.初步配置Linux

powershell启动wsl

### 1. apt换下载源

#### tuna清华源

[ubuntu | 镜像站使用帮助 | 清华大学开源软件镜像站 | Tsinghua Open Source Mirror](https://mirror.tuna.tsinghua.edu.cn/help/ubuntu/)

往下找到 `DEB822` 格式

```
Types: deb
URIs: https://mirrors.tuna.tsinghua.edu.cn/ubuntu
Suites: noble noble-updates noble-backports
Components: main restricted universe multiverse
Signed-By: /usr/share/keyrings/ubuntu-archive-keyring.gpg
```

#### ustc mirror中科大源

[Ubuntu - USTC Mirror Help](https://mirrors.ustc.edu.cn/help/ubuntu.html)

往下找到"当然也可以直接编辑 APT 源文件（需要使用 sudo）。以下是参考配置内容， **同时修改了软件源与安全更新源** ："

选 `Ubuntu 24.04` , `DEB822格式`

```
Types: deb
URIs: https://mirrors.ustc.edu.cn/ubuntu
Suites: noble noble-updates noble-backports
Components: main restricted universe multiverse
Signed-By: /usr/share/keyrings/ubuntu-archive-keyring.gpg

Types: deb
URIs: https://mirrors.ustc.edu.cn/ubuntu
Suites: noble-security
Components: main restricted universe multiverse
Signed-By: /usr/share/keyrings/ubuntu-archive-keyring.gpg
```

#### 更改apt下载源

`cd /etc/apt/sources.list.d`

`sudo vim ./ubuntu.sources`

不会用vim先去查用法，此处不再阐释

在第一个源前加入你想要的国内源 ~~小孩子才做选择，我全都要~~

#### 更新apt软件包列表与软件包

`sudo apt update`

`sudo apt upgrade -y`

### 2.配置Visual Studio Code与wsl

启动wsl

在宿主机打开Visual Studio Code，安装wsl拓展

点击左下角蓝色><键，选择 `连接到wsl` 即可

一般来讲，在wsl执行 `code .` 可以唤起宿主机的VSCode

若遇到问题(我忘了是什么问题了)可尝试以下解决方案

[[WSL2][systemd][interop] Unable to Execute Windows Binary when systemd enabled #884](https://github.com/microsoft/WSL/issues/8843#issuecomment-1337127239)

`cd /usr/lib/binfmt.d/`

`sudo touch WSLInterop.conf`

`sudo vim ./WSLInterop.conf`

写入 `:WSLInterop:M::MZ::/init:PF`

`sudo systemctl restart systemd-binfmt`

解决

## 七.安装pwndbg

我选择了在python3 venv环境下进行安装

网上有说pwndbg要py2的，但现在[pwndbg/pwndbg: Exploit Development and Reverse Engineering with GDB &amp; LLDB Made Easy](https://github.com/pwndbg/pwndbg)注明了

| pwndbg-gdb | - Python 3.10+<br />- GDB 12.1+ | Battle-tested on Ubuntu 22.04/24.04 |
| ---------- | ------------------------------- | ----------------------------------- |

所以就这样了，装完之后程序和我有一个能跑就行

powershell启动wsl

以下除 虚拟环境自身 以及 用到apt的 安装外

均在虚拟环境下安装

### 0.新建虚拟环境

`sudo apt install python3-venv`

`cd ~`   `mkdir pwn`   `cd pwn`

`python3 -m venv .pwn_venv`

`source .pwn_venv/bin/active` 启动虚拟环境

(可以使用 `echo "source ./.pwn_venv/bin/activate" > ./start_venv_command.txt` 与 `cat start_venv_command.txt` 来记住)

### 1.安装pwndbg

`cd ~/pwn`

`git clone https://github.com/pwndbg/pwndbg`

`cd pwndbg/`

`./setup.sh` (记得sudo输入密码)

### 2.安装pwncli

`cd ~/pwn`

`git clone https://github.com/RoderickChan/pwncli`

`cd pwncli/`

`pip3 install --editable .`

### 3.安装pwntools  & ROPgadget & onegadget

`pip install ROPgadget` （不知道为什么我的已经有了)

`pip install pwntools` (这个也是)

`sudo apt install ruby`

`gem install one_gadget`

gem换源

`gem sources --add https://mirrors.tuna.tsinghua.edu.cn/rubygems/ --remove https://rubygems.org/`

`gem sources -l` (应该只有镜像源一个)
