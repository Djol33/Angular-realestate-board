import { Pipe, PipeTransform } from '@angular/core';

@Pipe({
  name: 'hideEmail'
})
export class HideEmailPipe implements PipeTransform {

  transform(value: string): string {
    
    
    return value.slice(0,3) + '****' + value.slice(value.indexOf('@') -1);
  }

}
