#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#include <time.h>
#include <unistd.h>                                           

int main() { 
    int length = 16;

    char *password = malloc(length + 1);

    char *upper = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    char *lower = "abcdefghijklmnopqrstuvwxyz";
    char *digits = "0123456789";
    char *special = "!@#$^&*()-+";


    int upper_length = strlen(upper);
    int lower_length = strlen(lower);
    int digits_length = strlen(digits);
    int special_length = strlen(special);

    srand(time(NULL));
    for (int i = 0; i < length; i++) {
        int c_type = rand() % 4;
        if (c_type == 0) {
            password[i] = upper[rand() % upper_length];
        } else if (c_type == 1) {
            password[i] = lower[rand() % lower_length];
        } else if (c_type == 2) {
            password[i] = digits[rand() % digits_length];
        } else {
            password[i] = special[rand() % special_length];
        }
    }
    password[length] = '\0';

    printf(" %s\n", password);
    free(password);
    return 0;
}