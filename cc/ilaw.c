#include <stdio.h>
#include <string.h> // Required for string comparison

int main() {
    char color[20]; // Increased buffer size for safety

    // Ask the user to input the current traffic light color.
    printf("Enter traffic light color: ");
    scanf("%19s", color); // Limit input to avoid buffer overflow

    // Convert input to lowercase for case-insensitive comparison
    for (int i = 0; color[i]; i++) {
        if (color[i] >= 'A' && color[i] <= 'Z') {
            color[i] = color[i] + ('a' - 'A');
        }
    }

    // Display the appropriate action
    if (strcmp(color, "red") == 0) {
        printf("Action: Stop\n");
    } else if (strcmp(color, "yellow") == 0) {
        printf("Action: Get Ready\n");
    } else if (strcmp(color, "green") == 0) {
        printf("Action: Go\n");
    } else {
        printf("Invalid color input!\n");
    }

    return 0;
}