#include <stdio.h>

int main() {
    float classStanding, prelim, midterm, finals;
    const float totalPossible = 60.0;
    const float weight = 36.0;

    printf("Simple Grade Calculator\n\n");

    printf("Enter Class standing score: ");
    scanf("%f", &classStanding);
    printf("Enter Prelims score: ");
    scanf("%f", &prelim);
    printf("Enter Midterm score: ");
    scanf("%f", &midterm);
    printf("Enter Finals score: ");
    scanf("%f", &finals);

    float classStandingPart = (classStanding / totalPossible) * weight;
    float prelimPart = (prelim / totalPossible) * weight;
    float midtermPart = (midterm / totalPossible) * weight;
    float finalsPart = (finals / totalPossible) * weight;

    float finalGrade = classStandingPart + prelimPart + midtermPart + finalsPart;

    printf("\nYour final grade is: %.2f%%\n", finalGrade);
    printf("Example:\n");
    printf("Class standing: (%.0f / %.0f) × %.0f = %.2f\n", classStanding, totalPossible, weight, classStandingPart);
    printf("Prelims: (%.0f / %.0f) × %.0f = %.2f\n", prelim, totalPossible, weight, prelimPart);
    printf("Midterm: (%.0f / %.0f) × %.0f = %.2f\n", midterm, totalPossible, weight, midtermPart);
    printf("Finals: (%.0f / %.0f) × %.0f = %.2f\n", finals, totalPossible, weight, finalsPart);
    printf("Total: %.2f + %.2f + %.2f + %.2f = %.2f\n",
           classStandingPart, prelimPart, midtermPart, finalsPart, finalGrade);

    if (finalGrade >= 60.0) {
        printf("\nPassed\n");
    } else {
        printf("\nFailed\n");
    }

    return 0;
}