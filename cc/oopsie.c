#include <stdio.h>
int main (){

    char name1[];
    char name2[];
    int age1;
    int age2;
    printf("Name: %s, Age: %d\n", name1, age1);
    printf("Name: %s, Age: %d\n", name2, age2);
    scanf("%d",& age1,age2);
    fgets("%c",&name1,name2);
    
    int sum = age1 + age2;
    int difference = age2 - age1;
    int product = age1 * age2;
    int quotient = age2 / age1;
    int remainder = age2 % age1;

    printf("Total Age: %d\n", sum);
    printf("Age Difference: %d\n", difference);
    printf("Age Product: %d\n", product);
    printf("Age Quotient: %d\n", quotient);
    printf("Age Remainder: %d\n", remainder);

    return 0;
}