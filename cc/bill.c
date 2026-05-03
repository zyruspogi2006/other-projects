#include <stdio.h>

int main() {
    int kwh;
    float total_bill = 0.0;
    

    printf("1 Enter electricity consumption (kWh): ");
    scanf("%d", &kwh);
    
    // 3. If the user enters a negative number, display "Invalid input!".
    if (kwh < 0) {
        printf("Invalid input!\n");
    } 
    // 2. Compute the total bill using the rules:
    else {
        if (kwh >= 0 && kwh <= 100) {
            // 0-100 kWh - P5.00 per kWh
            total_bill = kwh * 5.00; 
        } else if (kwh >= 101 && kwh <= 200) {
            // 101-200 kWh - P6.50 per kWh
            total_bill = kwh * 6.50; 
        } else if (kwh >= 201 && kwh <= 300) {
            // 201-300 kWh - P8.00 per kWh
            total_bill = kwh * 8.00;
        } else { // kwh > 300
            // Above 300 kWh - P10.00 per kWh
            total_bill = kwh * 10.00;
        }

        // Display the total bill (Sample Output format)
        printf("2 Your total bill is: P%.2f\n", total_bill); 
    }

    return 0;
}