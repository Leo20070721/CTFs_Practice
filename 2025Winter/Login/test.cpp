#include <bits/stdc++.h>
using namespace std;
#define lli long long
//#define int long long
inline void _QuickStreamOpen(){
	ios::sync_with_stdio(false);
    cin.tie(0);
    cout.tie(0);
}
const bool _QuickStream=true;
const bool _FILE=false;
const int  _TEST=0;
//------------------------------------------
char v4;
unsigned char res[50] = {
    0xDD, 0x60, 0x32, 0x89, 0xDC, 0xCE, 0xB6, 0x41, 0x8B, 0x69, 0xC6, 0x37, 0x4E, 0x3B, 0x43, 0xEB, 
    0x2C, 0x54, 0xFE, 0x06, 0xF5, 0xDC, 0xB4, 0x06, 0x9F, 0x0E, 0xD1, 0x00, 0x00, 0x00, 0x00, 0x00, 
    0x00, 0x00, 0x00, 0x00, 0x00, 0x00, 0x00, 0x00, 0x00, 0x00, 0x00, 0x00, 0x00, 0x00, 0x00, 0x00, 
    0x00, 0x00
};
int v5;
signed main(){
	if(_QuickStream){_QuickStreamOpen();}
	if(_FILE){
		freopen(".in","r",stdin);
		freopen(".out","w",stdout);
	}
	srand(0);
	for (int i = 0; i <= 10000; ++i )
      {
        v4 = rand();
        v5 = rand();
        res[v5 % 27] ^= v4;
      }
      
      for (int i_0 = 0; i_0 <= 26; ++i_0 )
      {
        printf("%c",res[i_0]);
      }

	return 0;
}

