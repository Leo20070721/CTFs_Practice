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

signed main(){
	char strs[500];
	time_t seed; // eax
  unsigned int v4; // eax

  puts("Reticulating splines, please wait..");
  seed = time(0);
  srand(seed);
  v4 = rand();
  puts((&strs)[v4 % 0xA]);                      // "9447{This_is_a_flag}"
  for(int i=0;i<=50;i++){
  	cout<<strs[i];
  }
	return 0;
}


