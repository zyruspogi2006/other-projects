#include <stdio.h>

int main() {
    int n;
    printf("Enter a number (1-30: ");
    scanf("%d", &n);
    
    printf("Allowed numbers: ");
    for(int i=1; i<=n; i++)
        if(i/10!=3 && i%10!=3)
            printf("%d ", i);
    printf("\n");
    return 0;
}

    
  //  printf("Allowed numbers: ");
    //for(int n=1; i<=29; i++)
      //  scanf("%d",&n);
    //if(n/10!=3 && n%10!=3) 
        
      //  printf("%d ", i);
   // return 0;
